<?php renderHeader('Create buyer account', null, takeFlash()); ?>
<section class="login-layout">
    <div class="login-side">
        <span class="eyebrow">Buyer registration</span>
        <h1>Create your verification account.</h1>
        <p>Choose the store that sold your device. You can then sign in and check the buyer and device information linked to your account.</p>
    </div>
    <div class="login-main">
        <span class="eyebrow">New buyer</span>
        <h2 style="margin-top:6px">Create a buyer account</h2>
        <p class="muted" style="margin:5px 0 21px">Review your automatically generated buyer ID below. You will use it to sign in.</p>
        <?php if ($sellers === []): ?>
            <div class="empty">No stores are registered yet. Contact the store administrator before creating an account.</div>
        <?php else: ?>
            <form method="post" action="<?= h(appUrl('controllers/actions.php')) ?>">
                <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
                <input type="hidden" name="action" value="register_buyer">
                <div class="field" style="margin-top:14px">
                    <label for="buyer_code">Your Buyer ID</label>
                    <input id="buyer_code" name="buyer_code" value="<?= h($buyerCode) ?>" readonly>
                    <p class="hint">Keep this ID to sign in after registration.</p>
                </div>
                <div class="field" style="margin-top:14px">
                    <label for="first_name">First name</label>
                    <input id="first_name" name="first_name" maxlength="120" autocomplete="given-name" required>
                </div>
                <div class="field" style="margin-top:14px">
                    <label for="middle_name">Middle name <span class="muted">(optional)</span></label>
                    <input id="middle_name" name="middle_name" maxlength="120" autocomplete="additional-name">
                </div>
                <div class="field" style="margin-top:14px">
                    <label for="last_name">Last name</label>
                    <input id="last_name" name="last_name" maxlength="120" autocomplete="family-name" required>
                </div>
                <div class="field" style="margin-top:14px">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" maxlength="254" placeholder="name@example.com" required>
                </div>
                <div class="field" style="margin-top:14px">
                    <label for="mobile_number">Mobile number</label>
                    <input id="mobile_number" name="mobile_number" type="tel" inputmode="numeric" autocomplete="tel-national" minlength="11" maxlength="11" pattern="09[0-9]{9}" title="Enter exactly 11 digits starting with 09." placeholder="09XXXXXXXXX" required>
                    <p class="hint">Enter exactly 11 digits, starting with 09.</p>
                </div>
                <div class="field" style="margin-top:14px">
                    <label for="seller_id">Store</label>
                    <select id="seller_id" name="seller_id" required>
                        <option value="">Choose a store</option>
                        <?php foreach ($sellers as $seller): ?>
                            <option value="<?= (int) $seller['id'] ?>"><?= h($seller['store_label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="field" style="margin-top:14px">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" minlength="10" autocomplete="new-password" required>
                    <p class="hint">At least 10 characters.</p>
                </div>
                <div class="field" style="margin-top:14px">
                    <label for="password_confirm">Confirm password</label>
                    <input id="password_confirm" name="password_confirm" type="password" minlength="10" autocomplete="new-password" required>
                </div>
                <div class="form-actions"><button class="button" type="submit">Create account</button></div>
            </form>
        <?php endif; ?>
        <p class="footnote">Already registered? <a href="<?= h(appUrl('index.php')) ?>">Sign in</a></p>
    </div>
</section>
<?php renderFooter(); ?>
