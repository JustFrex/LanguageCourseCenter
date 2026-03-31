<?php include __DIR__ . '/../header.php'; ?>

<?php
$days = [
    1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday',
    4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Class Schedule</h2>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="index.php?controller=groups&action=create" class="btn btn-primary">Create New Group</a>
    <?php endif; ?>
</div>

<table class="table table-bordered table-striped align-middle">
    <thead class="table-light">
        <tr>
            <th>Course</th>
            <th>Teacher</th>
            <th>Room</th>
            <th>Day & Time</th> <th>Capacity</th>
            <?php if (isset($_SESSION['role'])): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($groups as $g): ?>
            <tr>
                <td>
                    <strong><?= htmlspecialchars($g['course_title'] ?? 'Course') ?></strong>
                    <?php if (isset($g['level'])): ?>
                        <span class="badge bg-secondary ms-1"><?= $g['level'] ?></span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($g['teacher_name'] ?? 'TBA') ?></td>
                <td><?= htmlspecialchars($g['room_name'] ?? 'TBA') ?></td>
                <td>
                    <?php
                    $dayName = $days[$g['day_of_week']] ?? 'Unknown';
                    $start = date('H:i', strtotime($g['start_time']));
                    $end = date('H:i', strtotime($g['end_time']));
                    ?>
                    <span class="badge bg-info text-dark"><?= $dayName ?></span><br>
                    <small><?= $start ?> - <?= $end ?></small>
                </td>
                <td><?= $g['capacity'] ?></td>
                <?php if (isset($_SESSION['role'])): ?>
                    <td>
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <div class="d-flex gap-1">
                                <a href="index.php?controller=groups&action=edit&id=<?= $g['id'] ?>" 
                                   class="btn btn-sm btn-warning">Edit</a>
                                <a href="index.php?controller=groups&action=enroll&id=<?= $g['id'] ?>" 
                                   class="btn btn-sm btn-success">Enrollment</a>
                                <a href="index.php?controller=attendance&action=manage&group_id=<?= $g['id'] ?>" 
                                   class="btn btn-sm btn-secondary">Attendance</a>
                                <form action="index.php?controller=groups&action=delete" method="POST" 
                                      onsubmit="return confirm('Are you sure? This will delete the group and remove all students from it.');">
                                    <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
                                    <input type="hidden" name="id" value="<?= $g['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        <?php elseif ($_SESSION['role'] === 'student'): ?>
                            <a href="index.php?controller=groups&action=join&id=<?= $g['id'] ?>" 
                               class="btn btn-sm btn-success">Enroll</a>
                           <?php endif; ?>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../footer.php'; ?>