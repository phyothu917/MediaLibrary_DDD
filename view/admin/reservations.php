<?php require BASE_PATH . '/view/Layout/admin_layout.php'; ?>

<style>
    /* Scoped strictly to the wrapper to protect the sidebar layout */
    .admin-retro-wrap {
        --bg-surface: #ffffff;
        --bg-app: #f8fafc;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --text-light: #94a3b8;
        --border-color: #e2e8f0;
        
        --primary-color: #4f46e5;
        --success-color: #10b981;
        --success-bg: #ecfdf5;
        --danger-color: #ef4444;
        --danger-bg: #fef2f2;
        --warning-color: #f59e0b;
        --warning-bg: #fffbeb;
        
        --radius-md: 12px;
        --radius-sm: 8px;
        --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.05), 0 1px 2px -1px rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);

        max-width: 1140px;
        margin: 2rem auto;
        padding: 0 1.5rem;
        font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    }

    /* Header Styling */
    .admin-retro-header {
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .admin-retro-header h2 {
        font-size: 1.75rem;
        font-weight: 700;
        margin: 0;
        color: var(--text-main);
        letter-spacing: -0.02em;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    /* Table Container Card */
    .admin-card-container {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }

    /* Clean, Modern Data Table */
    .admin-retro-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .admin-retro-table th {
        background: #f8fafc;
        color: var(--text-muted);
        padding: 1rem 1.5rem;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.05em;
        border-bottom: 1px solid var(--border-color);
    }

    .admin-retro-table td {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-main);
        font-size: 0.95rem;
        vertical-align: middle;
    }

    .admin-retro-table tr:last-child td {
        border-bottom: none;
    }

    .admin-retro-table tr:hover td {
        background-color: #f8fafc;
    }

    /* Subtle ID Hash styling */
    .id-badge {
        color: var(--text-light);
        font-weight: 500;
    }
    
    .id-value {
        color: var(--text-main);
        font-weight: 600;
    }

    /* Metadata details */
    .user-name {
        font-weight: 500;
        color: var(--text-main);
    }

    .media-title {
        font-weight: 600;
        color: var(--primary-color);
    }

    .date-text {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    /* Status Badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.75rem;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        background: var(--warning-bg);
        color: var(--warning-color);
    }
    
    .status-dot {
        width: 6px;
        height: 6px;
        background: currentColor;
        border-radius: 50%;
    }

    /* Action Buttons */
    .action-group {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        padding: 0.5rem 0.85rem;
        border-radius: var(--radius-sm);
        transition: var(--transition);
        border: 1px solid transparent;
    }

    .action-btn.approve {
        color: var(--success-color);
        background: var(--success-bg);
    }

    .action-btn.approve:hover {
        background: var(--success-color);
        color: #ffffff;
        box-shadow: var(--shadow-sm);
    }

    .action-btn.reject {
        color: var(--danger-color);
        background: var(--danger-bg);
    }

    .action-btn.reject:hover {
        background: var(--danger-color);
        color: #ffffff;
        box-shadow: var(--shadow-sm);
    }

    /* Empty Box Redesign */
    .empty-box {
        background: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: var(--radius-md);
        padding: 5rem 2rem;
        text-align: center;
        box-shadow: var(--shadow-md);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
    }

    .empty-box-icon {
        color: var(--text-light);
        background: #f1f5f9;
        width: 64px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        margin-bottom: 0.5rem;
    }

    .empty-box h3 {
        margin: 0;
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-main);
    }

    .empty-box p {
        margin: 0;
        font-size: 0.95rem;
        color: var(--text-muted);
        max-width: 320px;
        line-height: 1.5;
    }
</style>

<div class="admin-retro-wrap">

    <div class="admin-retro-header">
        <h2>
            Pending Reservations
        </h2>
    </div>

    <?php if (empty($reservations)): ?>

        <div class="empty-box">
            <div class="empty-box-icon">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path></svg>
            </div>
            <h3>Queue is Empty</h3>
            <p>No pending items are currently waiting inside the reservation queue.</p>
        </div>

    <?php else: ?>

        <div class="admin-card-container">

            <table class="admin-retro-table">
                <thead>
                    <tr>
                        <th style="width: 100px;">ID</th>
                        <th>User</th>
                        <th>Media Title</th>
                        <th>Status</th>
                        <th>Pending Date</th>
                        <th style="width: 240px; text-align: center;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td>
                            <span class="id-badge">#</span><span class="id-value"><?= htmlspecialchars(
                                $r['reservation_id'] ?? '',
                            ) ?></span>
                        </td>

                        <td>
                            <div class="user-name">
                                <?= htmlspecialchars(
                                    $r['username'] ?? 'Unknown User',
                                ) ?>
                            </div>
                        </td>

                        <td>
                            <div class="media-title">
                                <?= htmlspecialchars(
                                    $r['media_title'] ?? 'Unknown Media',
                                ) ?>
                            </div>
                        </td>

                        <td>
                            <div class="status-badge">
                                <span class="status-dot"></span>Pending
                            </div>
                        </td>

                        <td>
                            <span class="date-text">
                                <?php if (!empty($r['pending_at'])): ?>
                                    <?= date(
                                        'M d, Y',
                                        strtotime($r['pending_at']),
                                    ) ?>
                                <?php elseif (!empty($r['created_at'])): ?>
                                    <?= date(
                                        'M d, Y',
                                        strtotime($r['created_at']),
                                    ) ?>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </span>
                        </td>

                        <td>
                            <div class="action-group">
                                <a href="index.php?page=admin-approve&id=<?= urlencode(
                                    $r['reservation_id'],
                                ) ?>"
                                   class="action-btn approve"
                                   onclick="return confirm('Approve this reservation?')">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    Approve
                                </a>

                                <a href="index.php?page=admin-reject&id=<?= urlencode(
                                    $r['reservation_id'],
                                ) ?>"
                                   class="action-btn reject"
                                   onclick="return confirm('Reject this reservation?')">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                    Reject
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

        </div>

    <?php endif; ?>

</div>

<?php require BASE_PATH . '/view/Layout/admin_footer.php'; ?>
