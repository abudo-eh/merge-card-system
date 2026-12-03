<section class="intro"><span class="eyebrow">Seller records</span><h1>Delete buyer card</h1><p class="muted">This removes only the selected device record.</p></section>
<section class="panel">
    <h2><?= h($card['model']) ?></h2>
    <p class="muted" style="margin-top:5px">Buyer: <?= h($card['buyer_name']) ?> (<?= h($card['buyer_code']) ?>) | Type: <?= h($card['device_type']) ?> | Serial: <span class="serial"><?= h($card['serial_number']) ?></span></p>
    <form method="post" action="<?= h(appUrl('controllers/actions.php')) ?>" class="form-actions" data-action-confirmation="<?= h('Permanently delete the buyer card for ' . $card['model'] . '? This cannot be undone.') ?>">
        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
        <input type="hidden" name="action" value="delete_card">
        <input type="hidden" name="card_id" value="<?= (int) $card['id'] ?>">
        <button class="button danger" type="submit">Confirm delete</button>
        <a class="button secondary" href="<?= h(appUrl('controllers/cards/view.php?id=' . (int) $card['id'])) ?>">Cancel</a>
    </form>
</section>
