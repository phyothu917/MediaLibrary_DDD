<?php
/** @var int $page */
/** @var int $totalPages */
/** @var string|null $section */
/** @var string|null $search */
?>
<?php if (($totalPages ?? 0) > 1): ?>
<style>
    /* Straight inline text container */
    .pagination {
        display: block !important;
        text-align: center !important;
        margin: 2rem 0 !important;
        font-size: 1rem !important;
        font-weight: normal !important;
        color: #727c7a !important;
        background: none !important;
        border: none !important;
        padding: 0 !important;
    }

    /* Straight text active number 1 */
    .pagination span {
        display: inline !important;
        padding: 0 5px !important;
        margin: 0 !important;
        background: none !important;
        color: #2a302f !important; /* Neutral dark text, no box background */
        font-weight: bold !important;
        border: none !important;
        text-decoration: none !important;
    }

    /* Straight text inactive links */
    .pagination a {
        display: inline !important;
        padding: 0 5px !important;
        margin: 0 !important;
        background: none !important;
        color: #727c7a !important; /* Muted gray for inactive numbers */
        font-weight: normal !important;
        border: none !important;
        text-decoration: none !important;
        transition: color 0.15s ease !important;
    }

    /* Hover style - transitions smoothly to your clean sage teal */
    .pagination a:hover {
        color: #54A498 !important; /* Your exact sage teal color */
        background: none !important;
        text-decoration: none !important; /* Keeps it perfectly straight, no lines */
        border: none !important;
    }
</style>

<div class="pagination">
    Pages:
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>

        <?php if ($i == $page): ?>
            <span><?= $i ?></span>
        <?php else: ?>
            <?php
            $query = [
                'page' => 'catalog',
                'pg' => $i,
            ];
            if (!empty($section)) {
                $query['cat'] = $section;
            }
            if (!empty($search)) {
                $query['s'] = $search;
            }
            ?>
            <a href="index.php?<?= http_build_query($query) ?>">
                <?= $i ?>
            </a>
        <?php endif; ?>

    <?php endfor; ?>
</div>
<?php endif; ?>
