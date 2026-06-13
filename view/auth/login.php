<?php $pageTitle = 'Login'; ?>
<?php require BASE_PATH . '/view/layout/header.php'; ?>

<style>
    /* Scaffolding Form Layout wrappers */
    .login-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 60vh;
        padding: 2rem 1.5rem;
    }

    .login-container {
        background: #ffffff;
        border: 1px solid var(--border-soft);
        border-radius: 8px;
        width: 100%;
        max-width: 420px;
        padding: 2.5rem;
        box-shadow: 0 4px 24px rgba(84, 164, 152, 0.06);
    }

    .login-container h2 {
        font-size: 1.75rem;
        font-weight: 800;
        margin: 0 0 1.75rem 0;
        color: var(--text-dark);
        text-align: center;
        letter-spacing: -0.02em;
    }

    /* Core Form Elements Components */
    .form-group {
        margin-bottom: 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .form-group label {
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #727c7a;
    }

    .form-group input {
        padding: 0.75rem 0.85rem;
        font-family: inherit;
        font-size: 0.95rem;
        border: 1px solid var(--border-soft);
        border-radius: 4px;
        background: #ffffff;
        color: var(--text-dark);
        transition: border-color 0.2s ease;
    }

    .form-group input:focus {
        outline: none;
        border-color: var(--header-bg);
    }

    /* Form Action Trigger Element matches #54A498 */
    .login-container button[type="submit"] {
        background: var(--header-bg);
        color: #ffffff;
        border: none;
        width: 100%;
        padding: 0.85rem;
        font-size: 0.95rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-radius: 4px;
        cursor: pointer;
        margin-top: 0.75rem;
        transition: opacity 0.2s ease;
    }

    .login-container button[type="submit"]:hover {
        opacity: 0.92;
    }

    /* Alternative Nav Redirection Links */
    .switch-view-text {
        margin-top: 1.5rem;
        text-align: center;
        font-size: 0.9rem;
        color: #727c7a;
    }

    .switch-view-text a {
        color: var(--header-bg);
        text-decoration: none;
        font-weight: 700;
        transition: opacity 0.2s;
        margin-left: 0.25rem;
    }

    .switch-view-text a:hover {
        text-decoration: underline;
    }

    /* Custom Feedback Alerts Messaging Boxes */
    .alert {
        padding: 0.75rem 1rem;
        border-radius: 4px;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        line-height: 1.4;
    }

    .alert-error {
        background: rgba(255, 0, 0, 0.05);
        color: var(--original-red);
        border: 1px solid rgba(255, 0, 0, 0.15);
    }

    .alert-success {
        background: rgba(0, 128, 0, 0.05);
        color: var(--original-green);
        border: 1px solid rgba(0, 128, 0, 0.15);
    }

    .field-error {
        color: var(--original-red);
        font-size: 0.8rem;
        font-weight: 600;
        margin-top: 0.15rem;
    }
</style>

<div class="login-wrapper">
    <div class="login-container">
        <h2>Login</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=login">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" value="<?= htmlspecialchars(
                    $_POST['email'] ?? '',
                ) ?>">
                <?php if (!empty($errors['email'])): ?>
                    <small class="field-error"><?= htmlspecialchars(
                        $errors['email'][0],
                    ) ?></small>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password">
                <?php if (!empty($errors['password'])): ?>
                    <small class="field-error"><?= htmlspecialchars(
                        $errors['password'][0],
                    ) ?></small>
                <?php endif; ?>
            </div>

            <button type="submit">Login</button>

            <div class="switch-view-text">
                Don't have an account? <a href="index.php?page=register">Create one</a>
            </div>
        </form>
    </div>
</div>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>
