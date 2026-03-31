<?php include __DIR__ . '/../header.php'; ?>

<?php
$days = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
$dayName = $days[$group['day_of_week']] ?? 'Unknown';
$startTime = date('H:i', strtotime($group['start_time']));
$endTime = date('H:i', strtotime($group['end_time']));
?>

<h2>Join Class Group #<?= $group['id'] ?></h2>
<div class="alert alert-info">
    <i class="bi bi-calendar-event"></i> 
    <strong>Schedule:</strong> Every <?= $dayName ?> from <?= $startTime ?> to <?= $endTime ?>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
    </div>
    <?php if (!empty($alternatives)): ?>
        <div class="card border-success mb-4">
            <div class="card-header bg-success text-white">
                <i class="bi bi-lightbulb"></i> Good News! We found alternative groups for this course:
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Teacher</th>
                            <th>Availability</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($alternatives as $alt): ?>
                            <?php
                            $altDay = $days[$alt['day_of_week']] ?? 'Unknown';
                            $altStart = date('H:i', strtotime($alt['start_time']));
                            $altEnd = date('H:i', strtotime($alt['end_time']));
                            ?>
                            <tr>
                                <td>
                                    <strong><?= $altDay ?></strong><br>
                                    <?= $altStart ?> - <?= $altEnd ?>
                                </td>
                                <td><?= htmlspecialchars($alt['teacher_name']) ?></td>
                                <td>
                                    <span class="badge bg-success">
                                        <?= $alt['available_seats'] ?> seats left
                                    </span>
                                </td>
                                <td>
                                    <form action="index.php?controller=groups&action=storeSelfEnrollment" method="POST">
                                        <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
                                        <input type="hidden" name="group_id" value="<?= $alt['id'] ?>">
                                        <?php if (!$student && isset($_POST['first_name'])): ?>
                                            <input type="hidden" name="first_name" value="<?= htmlspecialchars($_POST['first_name']) ?>">
                                            <input type="hidden" name="last_name" value="<?= htmlspecialchars($_POST['last_name']) ?>">
                                            <input type="hidden" name="phone" value="<?= htmlspecialchars($_POST['phone']) ?>">
                                        <?php endif; ?>
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            Join Instead
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>
<form action="index.php?controller=groups&action=storeSelfEnrollment" method="POST" class="card p-4 shadow-sm">
    <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
    <input type="hidden" name="group_id" value="<?= $group['id'] ?>">
    <?php if ($student): ?>
        <div class="text-success mb-3">
            <i class="bi bi-check-circle-fill"></i> 
            We found your student profile (<strong><?= htmlspecialchars($student['first_name']) ?></strong>).
        </div>
        <p>Click below to confirm your enrollment.</p>
    <?php else: ?>
        <div class="alert alert-warning">
            We don't have your student details yet. Please complete your profile to join.
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="text" class="form-control" value="<?= $email ?>" disabled>
            <small class="text-muted">Linked to your login account</small>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label>Phone Number</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
    <?php endif; ?>
    <div class="mt-3">
        <button type="submit" class="btn btn-success btn-lg">Confirm Enrollment</button>
        <a href="index.php?controller=groups" class="btn btn-secondary btn-lg">Cancel</a>
    </div>
</form>

<?php include __DIR__ . '/../footer.php'; ?>