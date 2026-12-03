<section class="buyer-directory">
    <header class="buyer-directory-heading">
        <div>
            <span class="buyer-directory-eyebrow">CUSTOMER MANAGEMENT</span>
            <h2><?= $deviceTypeFilter === null ? 'Buyer directory' : 'Buyers who purchased ' . h($deviceTypeFilter) ?></h2>
            <p><?= $deviceTypeFilter === null ? 'View buyer accounts, membership levels, and purchase activity.' : 'Showing only buyers who purchased this device type.' ?></p>
        </div>
        <div class="buyer-directory-count">
            <span class="buyer-directory-count-icon" aria-hidden="true">B</span>
            <div>
                <strong><?= count($buyers) ?></strong>
                <span><?= count($buyers) === 1 ? 'buyer account' : 'buyer accounts' ?></span>
                <?php if ($deviceTypeFilter !== null || $customerTypeFilter !== null || $buyerSearch !== ''): ?>
                    <a class="buyer-directory-clear" href="<?= h(appUrl('controllers/seller.php?page=buyers')) ?>">Clear filters</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <form class="buyer-directory-filters" method="get" action="<?= h(appUrl('controllers/seller.php')) ?>">
        <input type="hidden" name="page" value="buyers">
        <label class="buyer-directory-search">
            Search buyers
            <input type="search" name="search" value="<?= h($buyerSearch) ?>" maxlength="100" placeholder="Name, buyer ID, or email">
        </label>
        <label>
            Device category
            <select name="device_type">
                <option value="">All categories</option>
                <?php foreach (DEVICE_TYPES as $deviceType): ?>
                    <option value="<?= h($deviceType) ?>" <?= $deviceType === $deviceTypeFilter ? 'selected' : '' ?>><?= h($deviceType) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Customer level
            <select name="customer_type">
                <option value="">All customer levels</option>
                <?php foreach (CUSTOMER_TYPES as $customerType => $customerTypeLabel): ?>
                    <option value="<?= h($customerType) ?>" <?= $customerType === $customerTypeFilter ? 'selected' : '' ?>><?= h($customerTypeLabel) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="buyer-directory-filter-actions">
            <button class="button" type="submit">Search</button>
        </div>
    </form>

    <?php if ($buyers === []): ?>
        <div class="buyer-directory-empty">
            <strong><?= $buyerSearch !== '' || $deviceTypeFilter !== null || $customerTypeFilter !== null ? 'No matching buyers' : 'No buyers yet' ?></strong>
            <p>
                <?php if ($buyerSearch !== '' || $deviceTypeFilter !== null || $customerTypeFilter !== null): ?>
                    No buyers match these search and filters.
                <?php else: ?>
                    Register a purchase to create your first buyer account.
                <?php endif; ?>
            </p>
            <?php if ($buyerSearch === '' && $deviceTypeFilter === null && $customerTypeFilter === null): ?>
                <a class="button" href="<?= h(appUrl('controllers/seller.php?page=add-buyer')) ?>">Register buyer</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="buyer-directory-grid">
            <?php foreach ($buyers as $buyer): ?>
                <?php
                $customerType = (string) $buyer['customer_type'];
                $customerTypeLabel = CUSTOMER_TYPES[$customerType] ?? 'Regular customer';
                $purchaseCount = (int) $buyer['card_count'];
                ?>
                <article class="buyer-card">
                    <header class="buyer-card-heading">
                        <span class="buyer-avatar" aria-hidden="true"><?= h(mb_strtoupper(mb_substr($buyer['name'], 0, 1))) ?></span>
                        <div class="buyer-card-identity">
                            <h3><?= h($buyer['name']) ?></h3>
                            <span>Buyer ID · <?= h($buyer['buyer_code']) ?></span>
                        </div>
                        <span class="buyer-membership-badge type-<?= h($customerType) ?>"><?= h($customerTypeLabel) ?></span>
                    </header>

                    <div class="buyer-card-stats">
                        <div class="buyer-card-stat">
                            <span>Email address</span>
                            <strong><?= h($buyer['email'] ?? 'Email not provided') ?></strong>
                        </div>
                        <div class="buyer-card-stat">
                            <span>Purchases</span>
                            <strong><?= $purchaseCount ?> <?= $purchaseCount === 1 ? 'device' : 'devices' ?></strong>
                        </div>
                        <div class="buyer-card-stat buyer-joined-stat">
                            <span>Joined</span>
                            <strong><?= h(substr($buyer['created_at'], 0, 10)) ?></strong>
                        </div>
                    </div>

                    <footer class="buyer-card-actions">
                        <a class="buyer-card-action primary" href="<?= h(appUrl('controllers/buyers/view.php?id=' . (int) $buyer['id'])) ?>">View <span aria-hidden="true">&rarr;</span></a>
                        <a class="buyer-card-action" href="<?= h(appUrl('controllers/buyers/edit.php?id=' . (int) $buyer['id'])) ?>">Edit</a>
                        <a class="buyer-card-action danger" href="<?= h(appUrl('controllers/buyers/delete.php?id=' . (int) $buyer['id'])) ?>">Delete</a>
                    </footer>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
