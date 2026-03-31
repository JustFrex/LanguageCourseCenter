<?php include __DIR__ . '/../header.php'; ?>

<h2>Create New Class Group</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
    </div>
<?php endif; ?>

<form action="index.php?controller=groups&action=store" method="POST" class="mt-4">
    <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
    <div class="row">
        <div class="col-md-4 mb-3">
            <label>Course</label>
            <select name="course_id" class="form-select" required>
                <option value="">-- Select Course --</option>
                <?php foreach ($courses as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= (isset($old['course_id']) && $old['course_id'] == $c['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['title']) ?> (<?= $c['level'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4 mb-3">
            <label>Teacher</label>
            <select name="teacher_id" class="form-select" required>
                <option value="">-- Select Teacher --</option>
                <?php foreach ($lecturers as $l): ?>
                    <option value="<?= $l['id'] ?>" <?= (isset($old['teacher_id']) && $old['teacher_id'] == $l['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($l['first_name'] . ' ' . $l['last_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4 mb-3">
            <label>Room</label>
            <select name="room_id" class="form-select" required>
                <option value="">-- Select Room --</option>
                <?php foreach ($rooms as $r): ?>
                    <option value="<?= $r['id'] ?>" <?= (isset($old['room_id']) && $old['room_id'] == $r['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($r['name']) ?> (Cap: <?= $r['capacity'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-3">
            <label>Day of Week</label>
            <select name="day_of_week" class="form-select" required>
                <?php 
                $days = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
                foreach ($days as $num => $name): 
                ?>
                    <option value="<?= $num ?>" <?= (isset($old['day_of_week']) && $old['day_of_week'] == $num) ? 'selected' : '' ?>>
                        <?= $name ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-3 mb-3">
            <label>Start Time</label>
            <input type="time" name="start_time" class="form-control" 
                   value="<?= isset($old['start_time']) ? htmlspecialchars($old['start_time']) : '' ?>" required>
        </div>

        <div class="col-md-3 mb-3">
            <label>End Time</label>
            <input type="time" name="end_time" class="form-control" 
                   value="<?= isset($old['end_time']) ? htmlspecialchars($old['end_time']) : '' ?>" required>
        </div>

        <div class="col-md-3 mb-3">
            <label>Class Capacity</label>
            <input type="number" name="capacity" class="form-control" 
                   value="<?= isset($old['capacity']) ? htmlspecialchars($old['capacity']) : '15' ?>" required>
        </div>
    </div>

    <button type="submit" class="btn btn-success">Save Recurring Schedule</button>
    <a href="index.php?controller=groups" class="btn btn-secondary">Cancel</a>
</form>

<?php include __DIR__ . '/../footer.php'; ?>