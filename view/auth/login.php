<?php $pageTitle = 'Login'; ?>
<?php require BASE_PATH . '/view/layout/header.php'; ?>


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