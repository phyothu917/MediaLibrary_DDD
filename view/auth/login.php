<?php $pageTitle = 'Login'; ?>
<?php require BASE_PATH . '/view/layout/header.php'; ?>
<style>
    :root {
        /* Matches your navbar color exactly */
        --brand-coral: #ef6f6c; 
        --brand-coral-hover: #d65b58;
        --background: #ffffff;
        --surface: #f9f9f9;
        --text-dark: #333333;
        --text-muted: #666666;
        --border-color: #dddddd;
        --error-bg: #fdf2f2;
        --error-text: #b91c1c;
        --success-bg: #f0fdf4;
        --success-text: #16a34a;
    }

    /* Outer wrapper to center the card on your page content area */
    .login-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        background-color: var(--background);
    }

    .login-container {
        background: var(--surface);
        padding: 30px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        width: 100%;
        max-width: 400px;
        box-sizing: border-box;
    }

    .login-container h2 {
        margin: 0 0 20px 0;
        color: var(--text-dark);
        font-size: 24px;
        font-weight: 600;
        text-align: center;
    }

    .form-group {
        margin-bottom: 20px;
        text-align: left; /* Ensures labels stay left-aligned */
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: var(--text-dark);
        font-size: 14px;
        font-weight: 600;
    }

    .form-group input[type="email"],
    .form-group input[type="password"] {
        width: 100%;
        padding: 10px 12px;
        font-size: 14px;
        border: 1px solid var(--border-color);
        border-radius: 4px;
        background-color: #ffffff;
        color: var(--text-dark);
        transition: border-color 0.2s;
        box-sizing: border-box;
    }

    /* Subtle focus ring matching your brand color */
    .form-group input[type="email"]:focus,
    .form-group input[type="password"]:focus {
        outline: none;
        border-color: var(--brand-coral);
    }

    /* Button styles matching your header links & search submit button */
    button[type="submit"] {
        width: 100%;
        padding: 12px;
        background-color: var(--brand-coral);
        color: #ffffff;
        border: none;
        border-radius: 4px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    button[type="submit"]:hover {
        background-color: var(--brand-coral-hover);
    }

    /* Error & Success Alert Boxes */
    .alert {
        padding: 10px 12px;
        border-radius: 4px;
        font-size: 14px;
        margin-bottom: 15px;
        text-align: left;
    }

    .alert-error {
        background-color: var(--error-bg);
        color: var(--error-text);
        border: 1px solid #fecaca;
    }

    .alert-success {
        background-color: var(--success-bg);
        color: var(--success-text);
        border: 1px solid #bbf7d0;
        margin-top: 15px;
    }
</style>

<div class="login-wrapper">
    <div class="login-container">
        <h2>Login</h2>

        <?php if (!empty($errors['general'])): ?>

    <div class="alert alert-error">
        <?= htmlspecialchars($errors['general'][0]) ?>
    </div>

<?php endif; ?>

        <form method="POST" action="index.php?page=login">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" >
                <?php if (!empty($errors['email'])): ?>

    <small style="color:red;">
        <?= htmlspecialchars($errors['email'][0]) ?>
    </small>

<?php endif; ?>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" >
                
                <?php if (!empty($errors['password'])): ?>

    <small style="color:red;">
        <?= htmlspecialchars($errors['password'][0]) ?>
    </small>

<?php endif; ?>
            </div>

            <button type="submit">Login</button>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars(
                    $success,
                ) ?></div>
            <?php endif; ?>
        </form>
    </div>
</div>