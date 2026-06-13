<?php require BASE_PATH . '/view/layout/header.php';
require_once BASE_PATH . '/inc/CustomPath.php';
?>

<style>
    /* Home Content Container Area Scaffolding */
    .home-hero {
        text-align: center;
        max-width: 700px;
        margin: 1.5rem auto 3.5rem auto;
        padding: 0 1.5rem;
    }

    .home-hero h2.title {
        font-size: 2.4rem;
        font-weight: 800;
        color: var(--text-dark);
        letter-spacing: -0.03em;
        margin: 0 0 1rem 0;
        line-height: 1.2;
    }

    .home-hero p.subtitle {
        font-size: 1.1rem;
        color: #727c7a;
        margin: 0;
        line-height: 1.6;
    }

    /* Premium Clean Catalog Item Layout Grid */
    .catalog-section {
        max-width: 1100px;
        margin: 0 auto 4rem auto;
        padding: 0 1.5rem;
    }

    .catalog {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 2.5rem 2rem;
    }

    /* Style bindings for potential custom ItemView element adjustments */
    .catalog li {
        transition: transform 0.2s ease;
    }

    .catalog li:hover {
        transform: translateY(-4px);
    }

    /* Fallback Alert Design Box */
    .empty-catalog-box {
        grid-column: 1 / -1;
        background: #ffffff;
        border: 1px solid var(--border-soft);
        border-radius: 8px;
        padding: 4rem 1rem;
        text-align: center;
    }

    .empty-catalog-box p {
        margin: 0;
        font-weight: 600;
        color: #727c7a;
        font-size: 1rem;
    }
</style>

<section class="home-hero">
    <h2 class="title">May we suggest something?</h2>
</section>

<main class="catalog-section">
    <ul class="catalog">
        <?php if (!empty($random) && is_array($random)): ?>
            <?php foreach ($random as $item): ?>
                <?= ItemView::render($item) ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-catalog-box">
                <p>No item records are currently available inside the collection system catalogue.</p>
            </div>
        <?php endif; ?>
    </ul>
</main>

<?php require BASE_PATH . '/view/layout/footer.php'; ?>
