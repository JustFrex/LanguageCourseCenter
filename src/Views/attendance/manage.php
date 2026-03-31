<?php include __DIR__ . '/../header.php'; ?>

<?php
$days = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
$classDayName = $days[$group['day_of_week']] ?? 'Unknown';
$selectedDayName = date('l', strtotime($date));
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Attendance: <?= htmlspecialchars($group['course_title'] ?? 'Group ' . $group['id']) ?></h2>
        <span class="badge bg-secondary">Meets on <?= $classDayName ?>s</span>
    </div>
    <a href="index.php?controller=attendance&action=export&group_id=<?= $groupId ?>" class="btn btn-outline-dark">
        <i class="bi bi-file-earmark-spreadsheet"></i> Export History (CSV)
    </a>
</div>

<form action="index.php" method="GET" class="row g-3 align-items-center mb-4 p-3 bg-light rounded border">
    <input type="hidden" name="controller" value="attendance">
    <input type="hidden" name="action" value="manage">
    <input type="hidden" name="group_id" value="<?= $groupId ?>">
    <div class="col-auto">
        <label class="fw-bold">Select Date:</label>
    </div>
    <div class="col-auto">
        <input type="date" name="date" class="form-control" value="<?= $date ?>" onchange="this.form.submit()">
    </div>
</form>

<?php if (!$isValidDay): ?>
    <div class="alert alert-warning text-center p-4">
        <h4><i class="bi bi-calendar-x"></i> No Class Scheduled</h4>
        <p>This group meets on <strong><?= $classDayName ?>s</strong>, but you selected a <strong><?= $selectedDayName ?></strong>.</p>
    </div>
<?php else: ?>

    <form action="index.php?controller=attendance&action=save" method="POST">
        <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
        <input type="hidden" name="group_id" value="<?= $groupId ?>">
        <input type="hidden" name="date" value="<?= $date ?>">

        <div class="card shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">Student Name</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $s): ?>
                        <?php
                        $sId = $s['student_id'];
                        $isPresent = ($s['status'] === 'present');
                        ?>
                        <tr>
                            <td class="ps-4"><?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name']) ?></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center align-items-center gap-3">
                                    <span class="small text-muted">Absent</span>
                                    <div class="form-check form-switch">
                                        <input type="hidden" name="attendance[<?= $sId ?>]" value="absent">
                                        <input class="form-check-input" type="checkbox" role="switch" 
                                               name="attendance[<?= $sId ?>]" value="present" 
                                               style="transform: scale(1.3);" <?= $isPresent ? 'checked' : '' ?>>
                                    </div>
                                    <span class="small text-muted">Present</span>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="text-end mt-4">
            <button type="submit" class="btn btn-primary btn-lg px-5">Save Attendance</button>
        </div>
    </form>
<?php endif; ?>

<?php include __DIR__ . '/../footer.php'; ?>