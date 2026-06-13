<style>
    /* Clean Minimal Breadcrumb List Wrappers */
    .navigation-breadcrumbs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
    }

    /* Text Underline Configuration for the Path Links */
    .navigation-breadcrumbs a {
        color: #54A498;
        text-decoration: none;
        transition: opacity 0.15s ease;
    }

    .navigation-breadcrumbs a:hover {
        text-decoration: underline;
        text-underline-offset: 4px;
        text-decoration-thickness: 1px;
    }

    /* Structural Segment Separators */
    .navigation-breadcrumbs .path-separator {
        color: #a4aea3;
        font-weight: 400;
        user-select: none;
    }

    /* Terminus Current Node Text Rules */
    .navigation-breadcrumbs .current-path-node {
        color: #727c7a;
        max-width: 300px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

<div class="navigation-breadcrumbs">
    <a href="index.php?page=catalog">Full Catalog</a>
    <span class="path-separator">&gt;</span>

    <a href="index.php?page=catalog&cat=<?= urlencode(
        strtolower($item['category'] ?? ''),
    ) ?>">
        <?= htmlspecialchars($item['category'] ?? '') ?>
    </a>

    <span class="path-separator">&gt;</span>

    <span class="current-path-node">
        <?= htmlspecialchars($item['title'] ?? '') ?>
    </span>
</div>