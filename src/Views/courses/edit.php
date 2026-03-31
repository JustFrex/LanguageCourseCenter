<?php include __DIR__ . '/../header.php'; ?>

<h2>Edit Course: <?= htmlspecialchars($course['title']) ?></h2>

<form action="index.php?controller=course&action=update" method="POST" class="mt-4">
    <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
    <input type="hidden" name="id" value="<?= $course['id'] ?>">

    <div class="mb-3">
        <label>Course Code</label>
        <input type="text" name="code" class="form-control" 
               value="<?= htmlspecialchars($course['code']) ?>" required>
    </div>

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" 
               value="<?= htmlspecialchars($course['title']) ?>" required>
    </div>

    <div class="mb-3">
        <label>Level (A1 - C2)</label>
        <select name="level" class="form-select">
            <?php
            $levels = ['A1', 'A2', 'B1', 'B2', 'C1', 'C2'];
            foreach ($levels as $lvl):
                ?>
                <option value="<?= $lvl ?>" <?= $course['level'] == $lvl ? 'selected' : '' ?>>
                    <?= $lvl ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Update Course</button>
    <a href="index.php?controller=course" class="btn btn-secondary">Cancel</a>
</form>

<?php include __DIR__ . '/../footer.php'; ?>

