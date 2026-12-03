<?php renderHeader('Buyer information verification', null, takeFlash()); ?>
<section class="login-layout">
    <aside class="login-side">
        <div class="login-side-content">
            <span class="login-kicker">BUYERCARD VERIFY</span>
            <h1>Your purchases,<br><span>verified in one place.</span></h1>
            <p>Sign in to review the buyer information and device purchases registered by your store.</p>

            <div class="login-card-preview" aria-hidden="true">
                <div class="preview-card-heading">
                    <span class="preview-card-mark">V</span>
                    <span>BUYER CARD</span>
                    <span class="preview-status"><i></i> VERIFIED</span>
                </div>
                <div class="preview-card-content">
                    <span class="preview-caption">PURCHASE HISTORY</span>
                    <div class="preview-product">
                        <span class="preview-product-icon"></span>
                        <span class="preview-lines"><i></i><i></i></span>
                        <span class="preview-check">&#10003;</span>
                    </div>
                    <div class="preview-product second-product">
                        <span class="preview-product-icon"></span>
                        <span class="preview-lines"><i></i><i></i></span>
                        <span class="preview-check">&#10003;</span>
                    </div>
                </div>
                <div class="preview-card-footer"><span>PRIVATE ACCOUNT ACCESS</span><span>SECURE</span></div>
            </div>

            <div class="login-benefits">
                <span>View purchases linked to your account</span>
                <span>Check product models and serial numbers</span>
                <span>Your account information stays private</span>
            </div>
        </div>
    </aside>

    <div class="login-main">
        <img class="hsn-logo login-form-logo" src="<?= h(appUrl('assets/images/hsn-logo.jpg')) ?>" alt="HSN Service Perfection">
        <div class="login-main-heading">
            <span class="login-main-eyebrow">ACCOUNT ACCESS</span>
            <h2>Welcome back</h2>
            <p>Enter your sign-in details to continue.</p>
        </div>

        <form method="post" action="<?= h(appUrl('controllers/actions.php')) ?>" class="login-form">
            <input type="hidden" name="csrf_token" value="<?= h(csrfToken()) ?>">
            <input type="hidden" name="action" value="login">
            <div class="field">
                <label for="account">Buyer ID or seller username</label>
                <input id="account" name="account" autocomplete="username" placeholder="Enter buyer ID or seller username" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Enter your password" required>
            </div>
            <button class="button login-submit" type="submit">Sign in <span aria-hidden="true">&rarr;</span></button>
        </form>

        <p class="login-register">New buyer? <a href="<?= h(appUrl('index.php?page=register')) ?>">Create an account</a></p>

    </div>
</section>
<?php renderFooter(); ?>
