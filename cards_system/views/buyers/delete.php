<section class="intro"><span class="eyebrow">Buyer account</span><h1>Delete buyer</h1><p class="muted">This permanently deletes the account and all buyer cards linked to it.</p></section>
<section class="panel">
    <h2><?= h($buyer['name']) ?></h2>
    <p class="muted" style="margin-top:5px">Buyer ID: <?= h($buyer['buyer_code']) ?> | Type: <?= h(CUSTOMER_TYPES[$buyer['customer_type']] ?? 'Regular customer') ?></p>
    <form method="post" action="<?= h(appUrl('controllers/actions.php')) ?>" class="form-actions" data-action-confirmation="<?= h('Permanently delete buyer ' . $buyer['name'] . ' and all linked cards? This cannot be undone.') ?>">
        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
        <input type="hidden" name="action" value="delete_buyer">
        <input type="hidden" name="buyer_id" value="<?= (int) $buyer['id'] ?>">
        <button class="button danger" type="submit">Confirm delete buyer and cards</button>
        <a class="button secondary" href="<?= h(appUrl('controllers/seller.php?page=buyers')) ?>">Cancel</a>
    </form>
</section>
