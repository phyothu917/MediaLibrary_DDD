<?php require BASE_PATH . '/view/Layout/header.php'; ?>

<?php if (!isset($item) || empty($item)): ?>
    <div style="max-width: 1100px; margin: 4rem auto; padding: 0 1.5rem; text-align: center;">
        <p style="font-size: 1.2rem; color: #5d6664; font-weight: 600;">Item not found inside the library directory.</p>
    </div>
    <?php return; ?>
<?php endif; ?>

<?php $category = strtolower($item['category'] ?? ''); ?>

<style>
    /* Details Page Scaffolding */
    .media-detail-wrap {
        max-width: 1100px;
        margin: 2rem auto;
        padding: 0 1.5rem;
    }

    /* Modern Flexbox Split Grid */
    .media-container {
        display: flex;
        gap: 3.5rem;
        align-items: flex-start;
        margin-top: 2rem;
    }

    /* Left Image Column */
    .media-picture {
        flex: 0 0 320px;
    }

    .media-picture img {
        width: 100%;
        height: auto;
        border-radius: 8px;
        border: 1px solid #e2ded8;
        box-shadow: 0 8px 24px rgba(84, 164, 152, 0.08);
        display: block;
    }

    /* Right Information Column */
    .media-details {
        flex: 1;
    }

    .media-details h1 {
        font-size: 2.2rem;
        margin: 0 0 1.5rem 0;
        color: #2a302f;
        font-weight: 800;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }

    /* Clean Spec Data Table */
    .media-spec-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 2.5rem;
    }

    .media-spec-table th {
        width: 160px;
        padding: 0.85rem 0;
        text-align: left;
        font-weight: 700;
        color: #727c7a;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #e2ded8;
    }

    .media-spec-table td {
        padding: 0.85rem 0;
        color: #2a302f;
        font-size: 1rem;
        border-bottom: 1px solid #e2ded8;
    }

    /* Premium Booking Block Context */
    .action-card {
        background: #ffffff;
        border: 1px solid #e2ded8;
        border-radius: 8px;
        padding: 1.5rem;
        max-width: 450px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }

    /* Main Action Button matching #54A498 */
    .btn-reserve {
        background-color: #54A498;
        color: #ffffff;
        border: none;
        padding: 0.85rem 2rem;
        font-size: 0.95rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-radius: 4px;
        cursor: pointer;
        width: 100%;
        transition: opacity 0.2s ease;
    }

    .btn-reserve:hover {
        opacity: 0.92;
    }

    /* Status Visual Accents */
    .status-block {
        margin-bottom: 0.5rem;
    }
    .status-badge {
        display: inline-block;
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 0.05em;
        padding: 0.35rem 0.75rem;
        border-radius: 4px;
    }
    .status-badge.pending { color: var(--original-orange); background: rgba(255, 165, 0, 0.1); }
    .status-badge.approved { color: var(--original-green); background: rgba(0, 128, 0, 0.1); }
    .status-badge.rejected { color: var(--original-red); background: rgba(255, 0, 0, 0.1); }

    .timestamp {
        display: block;
        color: #727c7a;
        font-size: 0.8rem;
        margin-top: 0.75rem;
    }

    .login-prompt {
        display: inline-block;
        color: #54A498;
        text-decoration: none;
        font-weight: 700;
        font-size: 0.95rem;
        border-bottom: 1px solid transparent;
        transition: border-color 0.2s;
    }

    .login-prompt:hover {
        border-bottom-color: #54A498;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .media-container {
            flex-direction: column;
            gap: 2rem;
        }
        .media-picture {
            flex: none;
            width: 100%;
            max-width: 260px;
            margin: 0 auto;
        }
    }
</style>

<div class="media-detail-wrap">
    
    <?php require BASE_PATH . '/view/partials/breadcrumbs.php'; ?>

    <div class="media-container">

        <!-- LEFT COLUMN: COVER IMAGE -->
        <div class="media-picture">
            <img src="<?= BASE_URL .
                '/' .
                htmlspecialchars($item['img'] ?? '') ?>" 
                 alt="<?= htmlspecialchars($item['title'] ?? '') ?>" />
        </div>

        <!-- RIGHT COLUMN: CORE META DATA & RESERVATIONS -->
        <div class="media-details">

            <h1><?= htmlspecialchars($item['title'] ?? '') ?></h1>

            <table class="media-spec-table">
                <tr>
                    <th>Category</th>
                    <td><?= htmlspecialchars($item['category'] ?? '') ?></td>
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

                <!-- CONDITIONAL CATEGORY FIELDS -->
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
                        <td><?= htmlspecialchars(
                            $item['publisher'] ?? 'N/A',
                        ) ?></td>
                    </tr>
                    <tr>
                        <th>ISBN</th>
                        <td><?= htmlspecialchars($item['isbn'] ?? 'N/A') ?></td>
                    </tr>

                <?php elseif ($category === 'movies'): ?>
                    <tr>
                        <th>Director</th>
                        <td><?= htmlspecialchars(
                            $item['director'] ?? 'N/A',
                        ) ?></td>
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

            <!-- ACTION AREA BOX -->
            <div class="action-card">
                <?php if (isset($_SESSION['user'])): ?>
                    
                    <?php if (empty($status)): ?>
                        <!-- AVAILABLE TO BOOK -->
                        <form method="POST" action="index.php?page=reservation-create">
                            <input type="hidden" name="media_id" value="<?= htmlspecialchars(
                                $item['media_id'] ?? '',
                            ) ?>">
                            <button type="submit" class="btn-reserve">Reserve Now</button>
                        </form>

                    <?php else: ?>
                        <!-- LOCK STATUS INFO DISPLAY -->
                        <div class="status-block">
                            <div style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: #727c7a; margin-bottom: 0.5rem; letter-spacing: 0.05em;">Reservation Status</div>
                            
                            <?php if ($status['status'] == 'PENDING'): ?>
                                <span class="status-badge pending">⏳ PENDING</span>
                            <?php elseif ($status['status'] == 'APPROVED'): ?>
                                <span class="status-badge approved">✔ APPROVED</span>
                            <?php else: ?>
                                <span class="status-badge rejected">✖ REJECTED</span>
                            <?php endif; ?>
                        </div>
                        
                        <?php $logTime =
                            $status['approved_at'] ??
                            ($status['rejected_at'] ??
                                ($status['pending_at'] ??
                                    $status['created_at'])); ?>

<span class="timestamp">
Log Entry: <?= date('M d, Y — h:i A', strtotime($logTime)) ?>
</span>
                    <?php endif; ?>

                <?php else: ?>
                    <!-- ANONYMOUS SESSIONS INTERFACE -->
                    <p style="margin: 0; font-size: 0.95rem; color: #727c7a;">
                        Want to check out this item? <a href="index.php?page=login" class="login-prompt">Login to reserve</a>
                    </p>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<?php require BASE_PATH . '/view/Layout/footer.php'; ?>
