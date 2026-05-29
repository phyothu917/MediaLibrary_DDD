<?php require BASE_PATH . '/view/layout/header.php';
require_once BASE_PATH . '/inc/CustomPath.php';
?>


<main class="wrapper">
    <h2 class="title">May we suggest something?</h2>

    <ul class="catalog">
        <?php if (!empty($random) && is_array($random)): ?>
    <?php foreach ($random as $item): ?>
        <?= ItemView::render($item) ?>
    <?php endforeach; ?>
<?php endif; ?>
    </ul>
</main>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>
