<?php include __DIR__ . '/../header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>All Courses</h2>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="index.php?controller=course&action=create" class="btn btn-primary">Add New Course</a>
    <?php endif; ?>
</div>



<table class="table table-striped">
    <thead>
        <tr>
            <th>Code</th>
            <th>Title</th>
            <th>Level</th>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($courses as $course): ?>
            <tr>
                <td><?= htmlspecialchars($course['code']) ?></td>
                <td><?= htmlspecialchars($course['title']) ?></td>
                <td><span class="badge bg-info"><?= htmlspecialchars($course['level']) ?></span></td>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <td>
                        <a href="index.php?controller=course&action=edit&id=<?= $course['id'] ?>" 
                           class="btn btn-sm btn-warning">Edit</a>
                        <form action="index.php?controller=course&action=delete" method="POST" style="display:inline-block;">
                            <input type="hidden" name="id" value="<?= $course['id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
                            <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('Are you sure? This will delete all groups and enrollments for this course!');">
                                Delete
                            </button>
                        </form>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php include __DIR__ . '/../footer.php'; ?>

