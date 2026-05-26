<?php $pageTitle = 'Register'; ?>
<?php require BASE_PATH . '/view/layout/header.php'; ?>

<style>
    :root {
        --brand-coral: #ef6f6c;
        --brand-coral-hover: #d65b58;
        --background: #ffffff;
        --surface: #f9f9f9;
        --text-dark: #333333;
        --text-muted: #666666;
        --border-color: #dddddd;
        --error-bg: #fdf2f2;
        --error-text: #b91c1c;
    }

    .register-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        background-color: var(--background);
    }

    .register-container {
        background: var(--surface);
        padding: 30px;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        width: 100%;
        max-width: 400px;
        box-sizing: border-box;
    }

    .register-container h2 {
        margin: 0 0 20px 0;
        color: var(--text-dark);
        font-size: 24px;
        font-weight: 600;
        text-align: center;
    }

    .form-group {
        margin-bottom: 20px;
        text-align: left;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: var(--text-dark);
        font-size: 14px;
        font-weight: 600;
    }

    .form-group input[type="text"],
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

    .form-group input[type="text"]:focus,
    .form-group input[type="email"]:focus,
    .form-group input[type="password"]:focus {
        outline: none;
        border-color: var(--brand-coral);
    }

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
        margin-top: 5px;
    }

    button[type="submit"]:hover {
        background-color: var(--brand-coral-hover);
    }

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

    .field-error {
        color: var(--error-text);
        font-size: 13px;
        margin-top: 5px;
        display: block;
    }

    .login-link-text {
        text-align: center;
        margin-top: 20px;
        font-size: 14px;
        color: var(--text-muted);
    }

    .login-link-text a {
        color: var(--brand-coral);
        text-decoration: none;
        font-weight: 600;
    }

    .login-link-text a:hover {
        text-decoration: underline;
    }
</style>

<div class="register-wrapper">

    <div class="register-container">

        <h2>Register</h2>

        <form method="POST" action="index.php?page=register">

            <div class="form-group">

                <label for="username">Name</label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    placeholder="Enter your name"
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                >

                <?php if (!empty($errors['username'])): ?>

                    <small class="field-error">
                        <?= htmlspecialchars($errors['username'][0]) ?>
                    </small>

                <?php endif; ?>

            </div>

            <div class="form-group">

                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                >

                <?php if (!empty($errors['email'])): ?>

                    <small class="field-error">
                        <?= htmlspecialchars($errors['email'][0]) ?>
                    </small>

                <?php endif; ?>

            </div>

            <div class="form-group">

                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                >

                <?php if (!empty($errors['password'])): ?>

                    <small class="field-error">
                        <?= htmlspecialchars($errors['password'][0]) ?>
                    </small>

                <?php endif; ?>

            </div>

                    <div class="form-group">

    <label for="confirm_password">Confirm Password</label>

    <input
        type="password"
        id="confirm_password"
        name="confirm_password"
        placeholder="Confirm your password"
    >

    <?php if (!empty($errors['confirm_password'])): ?>

        <small class="field-error">
            <?= htmlspecialchars($errors['confirm_password'][0]) ?>
        </small>

    <?php endif; ?>

</div>

            <button type="submit">
                Register
            </button>

        </form>

        <div class="login-link-text">
            Already have an account?
            <a href="index.php?page=login">
                Login here
            </a>
        </div>

    </div>

</div>