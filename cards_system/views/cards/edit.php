<section class="intro"><span class="eyebrow">Seller records</span><h1>Edit buyer card</h1><p class="muted">Update the buyer or device information for this record.</p></section>
<section class="panel">
    <form method="post" action="<?= h(appUrl('controllers/actions.php')) ?>" data-action-confirmation="<?= h('Save changes to the buyer card for ' . $card['model'] . '?') ?>">
        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
        <input type="hidden" name="action" value="update_card">
        <input type="hidden" name="card_id" value="<?= (int) $card['id'] ?>">
        <div class="field-grid">
            <div class="field span-2">
                <label for="buyer_id">Buyer</label>
                <select id="buyer_id" name="buyer_id" required>
                    <?php foreach ($buyers as $buyer): ?>
                        <option value="<?= (int) $buyer['id'] ?>" <?= (int) $buyer['id'] === (int) $card['buyer_id'] ? 'selected' : '' ?>>
                            <?= h($buyer['name']) ?> | <?= h($buyer['buyer_code']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field span-2">
                <label for="device_type">Device type</label>
                <select id="device_type" name="device_type" required>
                    <?php foreach (DEVICE_TYPES as $deviceType): ?>
                        <option value="<?= h($deviceType) ?>" <?= $deviceType === $card['device_type'] ? 'selected' : '' ?>><?= h($deviceType) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field span-2"><label for="model">Device model</label><input id="model" name="model" maxlength="120" value="<?= h($card['model']) ?>" required></div>
            <div class="field span-2"><label for="serial_number">Serial number</label><input id="serial_number" name="serial_number" maxlength="100" value="<?= h($card['serial_number']) ?>" required></div>
            <div class="field span-2">
                <label for="purchase_date">Purchase date</label>
                <div class="date-input-actions">
                    <input id="purchase_date" name="purchase_date" type="date" value="<?= h($card['purchase_date'] ?? '') ?>">
                    <button class="button secondary date-today-button" type="button" data-set-today>Today</button>
                </div>
            </div>
        </div>
        <div class="form-actions"><button class="button" type="submit">Save changes</button><a class="button secondary" href="<?= h(appUrl('controllers/cards/view.php?id=' . (int) $card['id'])) ?>">Cancel</a></div>
    </form>
</section>
