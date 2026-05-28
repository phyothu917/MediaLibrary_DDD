<?php $pageTitle = 'Register'; ?>
<?php require BASE_PATH . '/view/layout/header.php'; ?>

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