<?php
$mobileNumber = (string) ($buyer['mobile_number'] ?? '');
if (str_starts_with($mobileNumber, '+63')) {
    $mobileNumber = '0' . substr($mobileNumber, 3);
}
?>
<section class="intro"><span class="eyebrow">Buyer account</span><h1>Edit buyer</h1><p class="muted">Update buyer identity, contact details, and customer type.</p></section>
<section class="panel">
    <form method="post" action="<?= h(appUrl('controllers/actions.php')) ?>" data-action-confirmation="<?= h('Save these changes to ' . $buyer['name'] . '?') ?>">
        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
        <input type="hidden" name="action" value="update_buyer">
        <input type="hidden" name="buyer_id" value="<?= (int) $buyer['id'] ?>">
        <div class="field-grid">
            <div class="field"><label for="buyer_code">Buyer ID</label><input id="buyer_code" name="buyer_code" maxlength="30" value="<?= h($buyer['buyer_code']) ?>" required></div>
            <div class="field"><label for="first_name">First name</label><input id="first_name" name="first_name" maxlength="120" autocomplete="given-name" value="<?= h($buyer['first_name']) ?>" required></div>
            <div class="field"><label for="middle_name">Middle name <span class="optional-label">Optional</span></label><input id="middle_name" name="middle_name" maxlength="120" autocomplete="additional-name" value="<?= h($buyer['middle_name']) ?>"></div>
            <div class="field"><label for="last_name">Last name</label><input id="last_name" name="last_name" maxlength="120" autocomplete="family-name" value="<?= h($buyer['last_name']) ?>" required></div>
            <div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" maxlength="254" autocomplete="email" value="<?= h($buyer['email']) ?>" required></div>
            <div class="field"><label for="mobile_number">Mobile number</label><input id="mobile_number" name="mobile_number" type="tel" inputmode="numeric" autocomplete="tel-national" minlength="11" maxlength="11" pattern="09[0-9]{9}" title="Enter exactly 11 digits starting with 09." placeholder="09XXXXXXXXX" value="<?= h($mobileNumber) ?>" required><p class="hint">Enter exactly 11 digits, starting with 09.</p></div>
            <div class="field"><label for="customer_type">Customer type</label>
                <select id="customer_type" name="customer_type" required>
                    <?php foreach (CUSTOMER_TYPES as $value => $label): ?>
                        <?php $term = $value === 'vip' ? ' - 2-year membership' : ($value === 'premium_vip' ? ' - 5-year membership' : ' - no expiration'); ?>
                        <option value="<?= h($value) ?>" <?= $buyer['customer_type'] === $value ? 'selected' : '' ?>><?= h($label . $term) ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="hint">Changing the membership level starts a new term today.</p>
            </div>
        </div>
        <div class="form-actions"><button class="button" type="submit">Save buyer</button><a class="button secondary" href="<?= h(appUrl('controllers/seller.php?page=buyers')) ?>">Cancel</a></div>
    </form>
</section>
