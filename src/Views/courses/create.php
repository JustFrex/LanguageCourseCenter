<?php include __DIR__ . '/../header.php'; ?>

<h2>Add New Course</h2>
<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
    </div>
<?php endif; ?>
<form action="index.php?controller=course&action=store" method="POST" class="mt-4">
    <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
    <div class="mb-3">
        <label>Course Code (Unique)</label>
        <input type="text" name="code" class="form-control" placeholder="e.g. ENG-101" required>
    </div>

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" placeholder="e.g. English for Beginners" required>
    </div>

    <div class="mb-3">
        <label>Level</label>
        <select name="level" class="form-select">
            <option value="A1">A1 (Beginner)</option>
            <option value="A2">A2 (Elementary)</option>
            <option value="B1">B1 (Intermediate)</option>
            <option value="B2">B2 (Upper Intermediate)</option>
            <option value="C1">C1 (Advanced)</option>
            <option value="C2">C2 (Mastery)</option>
        </select>
    </div>

    <button type="submit" class="btn btn-success">Save Course</button>
    <a href="index.php?controller=course" class="btn btn-secondary">Cancel</a>
</form>

<?php include __DIR__ . '/../footer.php'; ?>

