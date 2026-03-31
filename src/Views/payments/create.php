<?php include __DIR__ . '/../header.php'; ?>

<h2>Record Payment</h2>

<form action="index.php?controller=payment&action=store" method="POST" class="mt-4">
    <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Student</label>
            <select name="student_id" class="form-select" required>
                <?php foreach ($students as $s): ?>
                    <option value="<?= $s['id'] ?>">
                        <?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label>Course Group</label>
            <select name="group_id" class="form-select" required>
                <?php foreach ($groups as $g): ?>
                    <option value="<?= $g['id'] ?>">
                        Group #<?= $g['id'] ?> - <?= htmlspecialchars($g['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="mb-3">
        <label>Amount ($)</label>
        <input type="number" step="0.01" name="amount" class="form-control" placeholder="e.g. 150.00" required>
    </div>
    <button type="submit" class="btn btn-success">Process Payment</button>
    <a href="index.php?controller=payment" class="btn btn-secondary">Cancel</a>
</form>

<?php include __DIR__ . '/../footer.php'; ?>

