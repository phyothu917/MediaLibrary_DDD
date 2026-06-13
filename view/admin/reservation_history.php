<?php require BASE_PATH . '/view/Layout/admin_layout.php'; ?>

<style>
.admin-history-scope {
    --ah-bg-surface: #ffffff;
    --ah-text-main: #2d3748;
    --ah-text-muted: #718096;
    --ah-text-light: #a0aec0;
    --ah-border-color: #e2e8f0;
    --ah-row-hover: #f8fafc;

    --ah-pending: #d97706;
    --ah-pending-bg: #fef3c7;
    --ah-approved: #16a34a;
    --ah-approved-bg: #dcfce7;
    --ah-rejected: #dc2626;
    --ah-rejected-bg: #fee2e2;
    --ah-paid: #2563eb;
    --ah-paid-bg: #dbeafe;

    max-width: 1400px;
    margin: 2rem auto;
    padding: 0 1.5rem;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}

.admin-history-scope .admin-history-header {
    margin-bottom: 2rem;
}

.admin-history-scope .admin-history-header h2 {
    font-size: 1.75rem;
    font-weight: 700;
    margin: 0;
    color: var(--ah-text-main);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.admin-history-scope .history-card {
    background: var(--ah-bg-surface);
    border: 1px solid var(--ah-border-color);
    border-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,.05),
                0 2px 4px -1px rgba(0,0,0,.03);
    overflow: hidden;
}

.admin-history-scope .table-responsive {
    width: 100%;
    overflow-x: auto;
}

.admin-history-scope .history-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    white-space: nowrap;
}

.admin-history-scope .history-table th {
    background: #f8fafc;
    padding: 1rem 1.25rem;
    font-size: .75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .05em;
    color: var(--ah-text-muted);
    border-bottom: 1px solid var(--ah-border-color);
}

.admin-history-scope .history-table td {
    padding: 1.25rem;
    border-bottom: 1px solid var(--ah-border-color);
    font-size: .9rem;
    color: var(--ah-text-main);
    vertical-align: middle;
}

.admin-history-scope .history-table tbody tr:last-child td {
    border-bottom: none;
}

.admin-history-scope .history-table tbody tr:hover {
    background-color: var(--ah-row-hover);
}

.admin-history-scope .id-hash {
    color: var(--ah-text-light);
}

.admin-history-scope .id-val {
    font-weight: 600;
}

.admin-history-scope .user-cell {
    font-weight: 500;
}

.admin-history-scope .media-title {
    max-width: 250px;
    overflow: hidden;
    text-overflow: ellipsis;
}

.admin-history-scope .date-muted {
    color: var(--ah-text-light);
}

.admin-history-scope .status-badge {
    display: inline-flex;
    align-items: center;
    padding: .35rem .75rem;
    border-radius: 9999px;
    font-size: .75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.admin-history-scope .status-pending {
    color: var(--ah-pending);
    background: var(--ah-pending-bg);
}

.admin-history-scope .status-approved {
    color: var(--ah-approved);
    background: var(--ah-approved-bg);
}

.admin-history-scope .status-rejected {
    color: var(--ah-rejected);
    background: var(--ah-rejected-bg);
}

.admin-history-scope .status-paid {
    color: var(--ah-paid);
    background: var(--ah-paid-bg);
}

.admin-history-scope .status-unknown {
    color: var(--ah-text-muted);
    background: var(--ah-border-color);
}

.admin-history-scope .empty-box {
    padding: 5rem 2rem;
    text-align: center;
    color: var(--ah-text-muted);
}
</style>

<div class="admin-history-scope">

    <div class="admin-history-header">
        <h2>📜 Reservation History</h2>
    </div>

    <?php if (empty($reservations)): ?>

        <div class="history-card">
            <div class="empty-box">
                <p>No reservation history found.</p>
            </div>
        </div>

    <?php else: ?>

        <div class="history-card">
            <div class="table-responsive">

                <table class="history-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Media</th>
                            <th>Status</th>

                            <th>Approved By</th>
                            <th>Approved Date</th>

                            <th>Rejected By</th>
                            <th>Rejected Date</th>

                            <th>Created</th>
                            <th>Paid</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($reservations as $r): ?>

                        <?php
                        $status = $r['status'] ?? 'UNKNOWN';
                        $class = strtolower($status);
                        ?>

                        <tr>

                            <td>
                                <span class="id-hash">#</span>
                                <span class="id-val">
                                    <?= htmlspecialchars(
                                        $r['reservation_id'] ?? '',
                                    ) ?>
                                </span>
                            </td>

                            <td class="user-cell">
                                <?= htmlspecialchars($r['username'] ?? 'N/A') ?>
                            </td>

                            <td>
                                <div
                                    class="media-title"
                                    title="<?= htmlspecialchars(
                                        $r['title'] ?? '',
                                    ) ?>"
                                >
                                    <?= htmlspecialchars(
                                        $r['title'] ?? 'N/A',
                                    ) ?>
                                </div>
                            </td>

                            <td>
                                <span class="status-badge status-<?= $class ?>">
                                    <?= htmlspecialchars($status) ?>
                                </span>
                            </td>

                            <!-- APPROVED BY -->
                            <td>
    <?= !empty($r['approved_by'])
        ? 'admin id ' . htmlspecialchars($r['approved_by'])
        : '—' ?>
</td>

                            <!-- APPROVED DATE -->
                            <td>
                                <?= !empty($r['approved_at'])
                                    ? date(
                                        'M d, Y',
                                        strtotime($r['approved_at']),
                                    )
                                    : '<span class="date-muted">—</span>' ?>
                            </td>

                            <!-- REJECTED BY -->
                            <td>
    <?= !empty($r['rejected_by']) ? htmlspecialchars($r['rejected_by']) : '—' ?>
</td>

                            <!-- REJECTED DATE -->
                            <td>
                                <?= !empty($r['rejected_at'])
                                    ? date(
                                        'M d, Y',
                                        strtotime($r['rejected_at']),
                                    )
                                    : '<span class="date-muted">—</span>' ?>
                            </td>

                            <!-- CREATED -->
                            <td>
                                <?= !empty($r['created_at'])
                                    ? date(
                                        'M d, Y',
                                        strtotime($r['created_at']),
                                    )
                                    : '<span class="date-muted">—</span>' ?>
                            </td>

                            <!-- PAID -->
                            <td>
                                <?= !empty($r['paid_at'])
                                    ? date('M d, Y', strtotime($r['paid_at']))
                                    : '<span class="date-muted">—</span>' ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>
        </div>

    <?php endif; ?>

</div>

<?php require BASE_PATH . '/view/Layout/admin_footer.php'; ?>
