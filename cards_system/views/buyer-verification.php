<section class="verification-page">
    <header class="verification-hero">
        <div class="verification-hero-top">
            <div class="verification-heading">
                <span class="verified-seal" aria-hidden="true">&#10003;</span>
                <div>
                    <span class="verification-eyebrow">BUYERCARD VERIFY</span>
                    <h1>Buyer card verification</h1>
                    <p>Check whether a Buyer ID belongs to a registered membership account.</p>
                </div>
            </div>
            <span class="membership-status <?= $membershipExpired ? 'status-expired' : 'status-active' ?>">
                <i aria-hidden="true"></i><?= h($membershipStatus) ?>
            </span>
        </div>
        <div class="verification-summary">
            <article class="verification-stat">
                <span>Membership level</span>
                <strong><?= h(CUSTOMER_TYPES[$user['customer_type']] ?? 'Regular customer') ?></strong>
            </article>
            <article class="verification-stat">
                <span>Membership expires</span>
                <strong><?= h($membershipExpirationDisplay) ?></strong>
            </article>
            <article class="verification-stat">
                <span>Devices purchased</span>
                <strong><?= count($cards) ?> <small><?= count($cards) === 1 ? 'device' : 'devices' ?></small></strong>
            </article>
        </div>
    </header>

    <section class="panel serial-verification-panel">
        <div class="panel-heading">
            <div>
                <h2>Verify a membership card</h2>
                <p class="muted">Enter the Buyer ID printed on a membership card to check its registration and status.</p>
            </div>
        </div>
        <form class="serial-verification-form" method="post" action="<?= h(appUrl('controllers/buyer.php?page=verification')) ?>">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="verification_type" value="membership_card">
            <div class="field">
                <label for="membership_buyer_code">Membership card Buyer ID</label>
                <input id="membership_buyer_code" name="buyer_code" type="text" maxlength="30" autocomplete="off" required
                       pattern="[A-Za-z0-9-]{3,30}"
                       value="<?= h(is_array($membershipCardVerificationResult) ? ($membershipCardVerificationResult['buyer_code'] ?? '') : '') ?>"
                       placeholder="Enter the Buyer ID on the card">
            </div>
            <button class="button" type="submit">Verify membership card</button>
        </form>

        <?php if (is_array($membershipCardVerificationResult)): ?>
            <?php $verifiedMembership = $membershipCardVerificationResult['membership'] ?? null; ?>
            <?php if (is_array($verifiedMembership)): ?>
                <article class="serial-verification-result verified" role="status" aria-live="polite">
                    <div class="serial-verification-result-heading">
                        <span class="serial-verification-result-icon" aria-hidden="true">&#10003;</span>
                        <div>
                            <h3>Membership card verified</h3>
                            <p>This Buyer ID matches a registered membership account.</p>
                        </div>
                    </div>
                    <dl class="serial-verification-details">
                        <div><dt>Buyer name</dt><dd><?= h($verifiedMembership['name']) ?></dd></div>
                        <div><dt>Buyer ID</dt><dd><?= h($verifiedMembership['buyer_code']) ?></dd></div>
                        <div><dt>Membership level</dt><dd><?= h(CUSTOMER_TYPES[$verifiedMembership['customer_type']] ?? 'Regular customer') ?></dd></div>
                        <div><dt>Status</dt><dd><?= h($verifiedMembership['status']) ?></dd></div>
                        <div><dt>Expires</dt><dd><?= h($verifiedMembership['expiration']) ?></dd></div>
                    </dl>
                </article>
            <?php else: ?>
                <article class="serial-verification-result not-found" role="status" aria-live="polite">
                    <div class="serial-verification-result-heading">
                        <span class="serial-verification-result-icon" aria-hidden="true">!</span>
                        <div>
                            <h3>No matching membership card found</h3>
                            <p>This Buyer ID does not match a registered membership account. Check it and try again.</p>
                        </div>
                    </div>
                </article>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <section class="panel verified-buyer-card">
        <header class="verified-buyer-heading">
            <div class="verified-buyer-title">
                <span class="verified-buyer-mark" aria-hidden="true">&#10003;</span>
                <div>
                    <span class="verified-buyer-eyebrow">ACCOUNT CONFIRMED</span>
                    <h2>Verified buyer details</h2>
                    <p>These details belong to your buyer account.</p>
                </div>
            </div>
            <span class="verified-buyer-status"><i aria-hidden="true"></i> Account verified</span>
        </header>
        <div class="verified-buyer-details-grid">
            <article class="verified-buyer-detail">
                <span>Full name</span>
                <strong><?= h($user['display_name']) ?></strong>
            </article>
            <article class="verified-buyer-detail">
                <span>Buyer ID</span>
                <strong><?= h($user['buyer_code']) ?></strong>
            </article>
            <article class="verified-buyer-detail">
                <span>Email address</span>
                <strong><?= h($user['email'] ?? 'Email not provided') ?></strong>
            </article>
            <article class="verified-buyer-detail">
                <span>Membership status</span>
                <strong><?= h($membershipStatus) ?></strong>
            </article>
        </div>
    </section>

</section>
