<?php require BASE_PATH . '/view/Layout/header.php'; ?>

<?php if (!isset($item) || empty($item)): ?>
    <p>Item not found</p>
    <?php return; ?>
<?php endif; ?>

<div class="section page">
    <div class="wrapper">

        <?php require BASE_PATH . '/view/partials/breadcrumbs.php'; ?>

        <div class="media-container">

            <div class="media-picture">
                <img
                    src="<?= BASE_URL .
                        '/' .
                        htmlspecialchars($item['img'] ?? '') ?>"
                    alt="<?= htmlspecialchars($item['title'] ?? '') ?>"
                />
            </div>

            <div class="media-details">

                <h1><?= htmlspecialchars($item['title'] ?? '') ?></h1>

                <table>
                    <tr>
                        <th>Category</th>
                        <td><?= htmlspecialchars(
                            $item['category'] ?? '',
                        ) ?></td>
                    </tr>

                    <tr>
                        <th>Genre</th>
                        <td><?= htmlspecialchars($item['genre'] ?? '') ?></td>
                    </tr>

                    <tr>
                        <th>Format</th>
                        <td><?= htmlspecialchars($item['format'] ?? '') ?></td>
                    </tr>

                    <tr>
                        <th>Year</th>
                        <td><?= htmlspecialchars($item['year'] ?? '') ?></td>
                    </tr>

                    <?php if (($item['category'] ?? '') === 'books'): ?>
                        <tr>
                            <th>Authors</th>
                            <td><?= implode(', ', $item['authors'] ?? []) ?:
                                'N/A' ?></td>
                        </tr>

                    <?php elseif (($item['category'] ?? '') === 'movies'): ?>
                        <tr>
                            <th>Director</th>
                            <td><?= htmlspecialchars(
                                $item['director'] ?? '',
                            ) ?></td>
                        </tr>

                        <tr>
                            <th>Stars</th>
                            <td><?= implode(', ', $item['stars'] ?? []) ?:
                                'N/A' ?></td>
                        </tr>

                    <?php elseif (($item['category'] ?? '') === 'music'): ?>
                        <tr>
                            <th>Artist</th>
                            <td><?= implode(', ', $item['authors'] ?? []) ?:
                                'N/A' ?></td>
                        </tr>
                    <?php endif; ?>

                </table>

            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/view/Layout/footer.php'; ?>
