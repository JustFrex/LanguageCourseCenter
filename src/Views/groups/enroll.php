<?php include __DIR__ . '/../header.php'; ?>

<?php
$days = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
$dayName = $days[$group['day_of_week']] ?? 'Unknown';
$startTime = date('H:i', strtotime($group['start_time']));
?>

<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
    </div>
<?php endif; ?>

<h2>Manage Enrollment</h2>
<h4><?= htmlspecialchars($group['course_name'] ?? 'Group ' . $group['id']) ?></h4>

<p class="text-muted">
    <strong><?= $dayName ?></strong> at <?= $startTime ?> | Room ID: <?= $group['room_id'] ?>
</p>

<hr>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">Add Student</div>
    <div class="card-body">
        <form action="index.php?controller=groups&action=storeEnrollment" method="POST">
            <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
            
            <input type="hidden" name="group_id" value="<?= $group['id'] ?>">

            <div class="input-group">
                <select name="student_id" class="form-select" required>
                    <option value="">-- Select Student --</option>
                    <?php foreach ($students as $s): ?>
                        <option value="<?= $s['id'] ?>">
                            <?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name']) ?> (<?= $s['email'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-success">Enroll</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-secondary text-white">Current Class List</div>
    <div class="card-body">
        <?php if (empty($currentStudents)): ?>
            <p class="text-muted">No students enrolled yet.</p>
        <?php else: ?>
            <table class="table table-sm align-middle">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($currentStudents as $student): ?>
                        <tr>
                            <td><?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></td>
                            <td><?= htmlspecialchars($student['email']) ?></td>
                            <td class="text-end">
                                
                                <form action="index.php?controller=groups&action=removeStudent" method="POST" style="display:inline-block;">
                                    <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
                                    
                                    <input type="hidden" name="group_id" value="<?= $group['id'] ?>">
                                    <input type="hidden" name="student_id" value="<?= $student['id'] ?>">

                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Are you sure you want to remove this student from the group?');">
                                        Remove
                                    </button>
                                </form>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>

