<section class="buyer-create">
    <header class="buyer-create-heading">
        <div>
            <span class="buyer-create-eyebrow">New customer</span>
            <h2>Add a buyer</h2>
            <p>Create the buyer account and record their first purchase together.</p>
        </div>
        <span class="buyer-create-tag">ACCOUNT <span aria-hidden="true">+</span> PURCHASE</span>
    </header>

    <form method="post" action="<?= h(appUrl('controllers/actions.php')) ?>" class="buyer-create-form" data-purchase-confirmation="purchase-confirm-dialog">
        <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
        <input type="hidden" name="action" value="create_buyer">

        <section class="buyer-form-section" aria-labelledby="buyer-profile-title">
            <div class="buyer-section-heading">
                <span class="buyer-step">01</span>
                <div>
                    <h3 id="buyer-profile-title">Buyer information</h3>
                    <p>Enter the buyer's identity and account details.</p>
                </div>
            </div>
            <div class="buyer-form-grid">
                <div class="field">
                    <label for="first_name">First name</label>
                    <input id="first_name" name="first_name" maxlength="120" autocomplete="given-name" placeholder="e.g. Alex" required>
                </div>
                <div class="field">
                    <label for="middle_name">Middle name <span class="optional-label">Optional</span></label>
                    <input id="middle_name" name="middle_name" maxlength="120" autocomplete="additional-name" placeholder="Middle name">
                </div>
                <div class="field">
                    <label for="last_name">Last name</label>
                    <input id="last_name" name="last_name" maxlength="120" autocomplete="family-name" placeholder="e.g. Santos" required>
                </div>
                <div class="field">
                    <label for="buyer_code">Generated Buyer ID</label>
                    <input type="hidden" name="buyer_code" value="<?= h($buyerCode) ?>">
                    <output id="buyer_code" class="buyer-code-display">
                        <span class="buyer-code-mark" aria-hidden="true">ID</span>
                        <strong><?= h($buyerCode) ?></strong>
                        <span class="buyer-code-tag" aria-hidden="true">Auto-generated</span>
                    </output>
                    <p class="buyer-field-hint">Share this ID with the buyer after registration.</p>
                </div>
                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" maxlength="254" placeholder="name@example.com" required>
                </div>
                <div class="field">
                    <label for="mobile_number">Mobile number</label>
                    <input id="mobile_number" name="mobile_number" type="tel" inputmode="numeric" autocomplete="tel-national" minlength="11" maxlength="11" pattern="09[0-9]{9}" title="Enter exactly 11 digits starting with 09." placeholder="09XXXXXXXXX" required>
                    <p class="buyer-field-hint">Enter exactly 11 digits, starting with 09.</p>
                </div>
                <div class="field">
                    <label for="customer_type">VIP level</label>
                    <select id="customer_type" name="customer_type" required>
                        <option value="regular">Regular customer - no expiration</option>
                        <option value="vip">VIP - 2-year membership</option>
                        <option value="premium_vip">Premium VIP - 5-year membership</option>
                    </select>
                    <p class="buyer-field-hint">Membership starts on the registration date.</p>
                </div>
                <div class="field">
                    <label for="buyer_password">Temporary password</label>
                    <input id="buyer_password" name="buyer_password" type="password" minlength="10" autocomplete="new-password" placeholder="At least 10 characters" required>
                </div>
            </div>
        </section>

        <section class="buyer-form-section purchase-section" aria-labelledby="buyer-purchase-title">
            <div class="buyer-section-heading">
                <span class="buyer-step purchase-step">02</span>
                <div>
                    <h3 id="buyer-purchase-title">First purchase</h3>
                    <p>These details will be added to the buyer's purchase history.</p>
                </div>
            </div>
            <div class="buyer-form-grid">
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
                    <label for="model">Device model</label>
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
        </section>

        <footer class="buyer-create-footer">
            <p>The buyer account and first purchase are saved together.</p>
            <button class="button buyer-create-submit" type="submit">Create buyer and purchase <span aria-hidden="true">&rarr;</span></button>
        </footer>
    </form>
    <?php require __DIR__ . '/../partials/purchase-confirm-dialog.php'; ?>
</section>
