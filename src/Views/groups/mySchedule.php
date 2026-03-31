<?php include __DIR__ . '/../header.php'; ?>

<?php 
$days = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
?>

<h2 class="mb-4">My Schedule</h2>

<?php if (empty($groups)): ?>
    <div class="alert alert-info">
        You are not enrolled in any classes yet. 
        <a href="index.php?controller=groups" class="alert-link">Browse Classes</a> to join one!
    </div>
<?php else: ?>
    <table class="table table-hover mt-4 align-middle">
    <thead>
        <tr>
            <th>Course</th>
            <th>Schedule</th> <th>Room</th>
            <th>Payment Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($groups as $g): ?>
        <tr>
            <td>
                <strong><?= htmlspecialchars($g['course_name']) ?></strong><br>
                <small class="text-muted"><?= htmlspecialchars($g['level']) ?></small>
            </td>

            <td>
                <?php 
                    $dayName = $days[$g['day_of_week']] ?? 'Unknown';
                    $startTime = date('H:i', strtotime($g['start_time']));
                    $endTime   = date('H:i', strtotime($g['end_time']));
                ?>
                <span class="badge bg-info text-dark"><?= $dayName ?></span><br>
                <small><?= $startTime ?> - <?= $endTime ?></small>
            </td>

            <td><?= htmlspecialchars($g['room_name']) ?></td>
            
            <td>
                <?php if ($g['is_paid']): ?>
                    <span class="badge bg-success">PAID ($<?= $g['price'] ?>)</span>
                <?php else: ?>
                    <span class="badge bg-danger">UNPAID ($<?= $g['price'] ?>)</span>
                <?php endif; ?>
            </td>

            <td>
                <?php if (!$g['is_paid']): ?>
                    <form action="index.php?controller=groups&action=payNow" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
                        <input type="hidden" name="group_id" value="<?= $g['id'] ?>">
                        <input type="hidden" name="amount" value="<?= $g['price'] ?>">
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="bi bi-credit-card"></i> Pay Now
                        </button>
                    </form>
                <?php else: ?>
                    <button class="btn btn-sm btn-secondary" disabled>Paid</button>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    </table>

<?php endif; ?>

<?php include __DIR__ . '/../footer.php'; ?>