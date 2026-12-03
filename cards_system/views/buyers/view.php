<section class="grid buyer-detail-layout">
    <article class="panel buyer-profile-panel">
        <header class="buyer-profile-hero">
            <div class="buyer-profile-identity">
                <span class="buyer-profile-eyebrow">CUSTOMER PROFILE</span>
                <h1><?= h($buyer['name']) ?></h1>
                <p>Registered buyer account</p>
            </div>
            <div class="buyer-profile-membership">
                <span>MEMBERSHIP LEVEL</span>
                <strong><?= h(CUSTOMER_TYPES[$buyer['customer_type']] ?? 'Regular customer') ?></strong>
            </div>
        </header>
        <div class="buyer-profile-grid">
            <article class="buyer-profile-detail">
                <span>Buyer ID</span>
                <strong><?= h($buyer['buyer_code']) ?></strong>
            </article>
            <article class="buyer-profile-detail">
                <span>Email address</span>
                <strong><?= h($buyer['email'] ?? 'Email not provided') ?></strong>
            </article>
            <article class="buyer-profile-detail">
                <span>Membership expires</span>
                <strong><?= h($buyer['membership_expires_at'] ?? 'No expiration') ?></strong>
            </article>
            <article class="buyer-profile-detail">
                <span>Registered</span>
                <strong><?= h(substr($buyer['created_at'], 0, 10)) ?></strong>
            </article>
        </div>
        <footer class="buyer-profile-actions">
            <a class="button" href="<?= h(appUrl('controllers/buyers/edit.php?id=' . (int) $buyer['id'])) ?>">Edit buyer <span aria-hidden="true">&rarr;</span></a>
            <a class="button secondary" href="<?= h(appUrl('controllers/seller.php?page=buyers')) ?>">Back to buyer list</a>
        </footer>
    </article>
    <article class="panel">
        <div class="panel-heading"><div><h2>Purchase history</h2><p class="muted">Device information associated with this buyer.</p></div><span class="count"><?= count($cards) ?></span></div>
        <?php if ($cards === []): ?>
            <div class="empty">No cards are registered for this buyer.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Device type</th><th>Model</th><th>Serial number</th><th>Purchase date</th><th>Actions</th></tr></thead>
                    <tbody>
                    <?php foreach ($cards as $card): ?>
                        <tr><td><?= h($card['device_type']) ?></td><td><?= h($card['model']) ?></td><td class="serial"><?= h($card['serial_number']) ?></td><td><?= h($card['purchase_date'] ?? '-') ?></td><td><div class="row-actions"><a href="<?= h(appUrl('controllers/cards/view.php?id=' . (int) $card['id'])) ?>">View</a><a href="<?= h(appUrl('controllers/cards/edit.php?id=' . (int) $card['id'])) ?>">Edit</a><a class="danger-link" href="<?= h(appUrl('controllers/cards/delete.php?id=' . (int) $card['id'])) ?>">Delete</a></div></td></tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </article>
    <article class="panel purchase-entry-panel">
        <header class="purchase-entry-heading">
            <div class="purchase-entry-title">
                <span class="purchase-entry-icon" aria-hidden="true">+</span>
                <div>
                    <span class="purchase-entry-eyebrow">New transaction</span>
                    <h2 id="purchase-entry-title">Register a purchase</h2>
                    <p>Add a product to this buyer's purchase history.</p>
                </div>
            </div>
            <span class="purchase-entry-tag">EXISTING BUYER</span>
        </header>
        <div class="purchase-buyer-summary">
            <span class="purchase-buyer-avatar" aria-hidden="true"><?= h(mb_strtoupper(mb_substr($buyer['name'], 0, 1))) ?></span>
            <div class="purchase-buyer-identity">
                <strong><?= h($buyer['name']) ?></strong>
                <span>Buyer ID: <?= h($buyer['buyer_code']) ?></span>
            </div>
            <span class="purchase-buyer-level"><?= h(CUSTOMER_TYPES[$buyer['customer_type']] ?? 'Regular customer') ?></span>
        </div>
        <form method="post" action="<?= h(appUrl('controllers/actions.php')) ?>" class="purchase-entry-form" aria-labelledby="purchase-entry-title" data-purchase-confirmation="purchase-confirm-dialog" data-purchase-buyer="<?= h($buyer['name']) ?>">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="create_card">
            <input type="hidden" name="buyer_id" value="<?= (int) $buyer['id'] ?>">
            <div class="purchase-entry-grid">
                <div class="field">
                    <label for="device_type">Device type</label>
                    <select id="device_type" name="device_type" required>
                        <option value="">Choose a device type</option>
                        <?php foreach (DEVICE_TYPES as $deviceType): ?>
                            <option value="<?= h($deviceType) ?>"><?= h($deviceType) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field">
                    <label for="model">Product / device model</label>
                    <input id="model" name="model" maxlength="120" placeholder="e.g. Northstar Air 14" required>
                </div>
                <div class="field">
                    <label for="serial_number">Serial number</label>
                    <input id="serial_number" name="serial_number" maxlength="100" placeholder="Enter the device serial number" required>
                </div>
                <div class="field">
                    <label for="purchase_date">Purchase date <span class="optional-label">Optional</span></label>
                    <div class="date-input-actions">
                        <input id="purchase_date" name="purchase_date" type="date">
                        <button class="button secondary date-today-button" type="button" data-set-today>Today</button>
                    </div>
                </div>
            </div>
            <footer class="purchase-entry-footer">
                <p>Device type, model, and serial number are required.</p>
                <button class="button purchase-entry-submit" type="submit">Save purchase <span aria-hidden="true">&rarr;</span></button>
            </footer>
        </form>
        <?php require __DIR__ . '/../partials/purchase-confirm-dialog.php'; ?>
    </article>
</section>
