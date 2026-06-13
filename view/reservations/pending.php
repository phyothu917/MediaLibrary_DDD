<?php require BASE_PATH . '/view/Layout/header.php'; ?>

<h2>Pending Reservations</h2>

<?php if (empty($reservations)): ?>
    <p>No pending reservations.</p>
<?php else: ?>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>User ID</th>
            <th>Media ID</th>
            <th>Date</th>
            <th>Action</th>
        </tr>

        <?php foreach ($reservations as $r): ?>
            <tr>
                <td><?= $r['reservation_id'] ?></td>
                <td><?= $r['user_id'] ?></td>
                <td><?= $r['media_id'] ?></td>
                <td><?= $r['created_at'] ?></td>
                <td>
                    <a href="index.php?page=reservation-approve&id=<?= $r['reservation_id'] ?>">Approve</a> |
                    <a href="index.php?page=reservation-reject&id=<?= $r['reservation_id'] ?>">Reject</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require BASE_PATH . '/view/Layout/footer.php'; ?>