<?php require BASE_PATH . '/view/Layout/header.php'; ?>

<?php if (!isset($item) || empty($item)): ?>
    <p>Item not found</p>
    <?php return; ?>
<?php endif; ?>

<?php $category = strtolower($item['category'] ?? ''); ?>

<div class="section page">
    <div class="wrapper">

        <?php require BASE_PATH . '/view/partials/breadcrumbs.php'; ?>

        <div class="media-container">

            <!-- IMAGE -->
            <div class="media-picture">
                <img
                    src="<?= BASE_URL .
                        '/' .
                        htmlspecialchars($item['img'] ?? '') ?>"
                    alt="<?= htmlspecialchars($item['title'] ?? '') ?>"
                />
            </div>

            <!-- DETAILS -->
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

                    <!-- BOOKS -->
                    <?php if ($category === 'books'): ?>
                        <tr>
                            <th>Authors</th>
                            <td>
                                <?= !empty($item['authors'])
                                    ? htmlspecialchars(
                                        implode(', ', $item['authors']),
                                    )
                                    : 'N/A' ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Publisher</th>
                            <td>
                                <?= htmlspecialchars(
                                    $item['publisher'] ?? 'N/A',
                                ) ?>
                            </td>
                        </tr>

                        <tr>
                            <th>ISBN</th>
                            <td>
                                <?= htmlspecialchars($item['isbn'] ?? 'N/A') ?>
                            </td>
                        </tr>

                    <!-- MOVIES -->
                    <?php elseif ($category === 'movies'): ?>
                        <tr>
                            <th>Director</th>
                            <td>
                                <?= htmlspecialchars(
                                    $item['director'] ?? 'N/A',
                                ) ?>
                            </td>
                        </tr>

                        <tr>
                            <th>Stars</th>
                            <td>
                                <?= !empty($item['stars'])
                                    ? htmlspecialchars(
                                        implode(', ', $item['stars']),
                                    )
                                    : 'N/A' ?>
                            </td>
                        </tr>

                    <!-- MUSIC -->
                    <?php elseif ($category === 'music'): ?>
                        <tr>
                            <th>Artists</th>
                            <td>
                                <?= !empty($item['artists'])
                                    ? htmlspecialchars(
                                        implode(', ', $item['artists']),
                                    )
                                    : 'N/A' ?>
                            </td>
                        </tr>
                    <?php endif; ?>

                </table>

            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/view/Layout/footer.php'; ?>
