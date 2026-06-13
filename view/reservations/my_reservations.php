<?php require BASE_PATH . '/view/Layout/header.php'; ?>

<style>
    .retro-wrap {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }

    .retro-wrap h2 {
        font-size: 1.6rem;
        font-weight: 700;
        margin-bottom: 1.75rem;
        color: var(--text-dark);
    }

    .modern-retro-table-container {
        background: #ffffff;
        border: 1px solid var(--border-soft);
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        overflow: hidden;
    }

    .modern-retro-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .modern-retro-table th {
        background: #fafafa;
        padding: 1rem;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.05em;
        color: #727c7a;
        border-bottom: 1px solid var(--border-soft);
    }

    .modern-retro-table td {
        padding: 1rem;
        border-bottom: 1px solid var(--border-soft);
        font-size: 0.95rem;
        vertical-align: middle;
    }

    .modern-retro-table tr:last-child td {
        border-bottom: none;
    }

    .status-text {
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 0.05em;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        display: inline-block;
    }

    .status-text.pending {
        color: var(--original-orange);
        background: rgba(255, 165, 0, 0.1);
    }

    .status-text.approved {
        color: var(--original-green);
        background: rgba(0, 128, 0, 0.1);
    }

    .status-text.rejected {
        color: var(--original-red);
        background: rgba(255, 0, 0, 0.1);
    }

    .status-text.paid {
        color: #0d6efd;
        background: rgba(13, 110, 253, 0.1);
    }

    .pay-btn {
        padding: 6px 12px;
        background: #0d6efd;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
        font-size: 0.85rem;
        display: inline-block;
    }

    .pay-btn:hover {
        background: #0b5ed7;
    }

    .empty-state {
        background: #ffffff;
        border: 1px solid var(--border-soft);
        border-radius: 8px;
        padding: 4rem 1rem;
        text-align: center;
    }

    .empty-state p {
        margin: 0;
        font-weight: 600;
        color: #727c7a;
    }
</style>

<div class="retro-wrap">

    <h2>My Reservations</h2>

    <?php if (empty($reservations)): ?>

        <div class="empty-state">
            <p>No reservations found in your history log.</p>
        </div>

    <?php else: ?>

        <div class="modern-retro-table-container">

            <table class="modern-retro-table">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Media</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Approved</th>
                        <th>Rejected</th>
                        <th>Paid</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($reservations as $r): ?>

                        <tr>

                            <!-- ID -->
                            <td>
                                <span style="color:#9da6a4;">#</span>
                                <strong>
                                    <?= htmlspecialchars(
                                        $r['reservation_id'],
                                    ) ?>
                                </strong>
                            </td>

                            <!-- Media -->
                            <td>
                                <?= htmlspecialchars($r['media_title']) ?>
                            </td>

                            <!-- STATUS -->
                            <td>
                                <?php if (
                                    ($r['status'] ?? '') ===
                                    'PENDING'
                                ): ?>
                                    <span class="status-text pending">PENDING</span>

                                <?php elseif (
                                    ($r['status'] ?? '') ===
                                    'APPROVED'
                                ): ?>
                                    <span class="status-text approved">APPROVED</span>

                                <?php elseif (
                                    ($r['status'] ?? '') ===
                                    'REJECTED'
                                ): ?>
                                    <span class="status-text rejected">REJECTED</span>

                                <?php elseif (
                                    ($r['status'] ?? '') ===
                                    'PAID'
                                ): ?>
                                    <span class="status-text paid">PAID</span>

                                <?php else: ?>
                                    <?= htmlspecialchars(
                                        $r['status'] ?? 'UNKNOWN',
                                    ) ?>
                                <?php endif; ?>
                            </td>

                            <!-- CREATED -->
                            <td>
                                <?= !empty($r['created_at'])
                                    ? date(
                                        'M d, Y',
                                        strtotime($r['created_at']),
                                    )
                                    : '-' ?>
                            </td>

                            <!-- APPROVED -->
                            <td>
                                <?= !empty($r['approved_at'])
                                    ? date(
                                        'M d, Y',
                                        strtotime($r['approved_at']),
                                    )
                                    : '-' ?>
                            </td>

                            <!-- REJECTED -->
                            <td>
                                <?= !empty($r['rejected_at'])
                                    ? date(
                                        'M d, Y',
                                        strtotime($r['rejected_at']),
                                    )
                                    : '-' ?>
                            </td>

                            <!-- PAID -->
                            <td>
                                <?= !empty($r['paid_at'])
                                    ? date('M d, Y', strtotime($r['paid_at']))
                                    : '-' ?>
                            </td>

                            <!-- ACTION -->
                            <td>

                                <?php if (
                                    ($r['status'] ?? '') === 'APPROVED' &&
                                    empty($r['paid_at'])
                                ): ?>

                                    <a class="pay-btn"
                                       href="index.php?page=payment-pay&reservation_id=<?= $r[
                                           'reservation_id'
                                       ] ?>">
                                        Pay Now
                                    </a>

                                <?php elseif (!empty($r['paid_at'])): ?>

                                    <span class="status-text paid">Paid</span>

                                <?php else: ?>

                                    <span style="color:#999;">-</span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>

<?php require BASE_PATH . '/view/Layout/footer.php'; ?>
