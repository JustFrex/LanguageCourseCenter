<?php include __DIR__ . '/../header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Lecturers</h2>
    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="index.php?controller=lecturer&action=create" class="btn btn-primary">Add Lecturer</a>
    <?php endif; ?>
</div>

<table class="table table-hover">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lecturers as $l): ?>
        <tr>
            <td><?= htmlspecialchars($l['first_name'] . ' ' . $l['last_name']) ?></td>
            <td><?= htmlspecialchars($l['email']) ?></td>
            
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <td>
                <a href="index.php?controller=lecturer&action=edit&id=<?= $l['id'] ?>" 
                   class="btn btn-sm btn-warning">Edit</a>

                <form action="index.php?controller=lecturer&action=delete" method="POST" style="display:inline-block;">
                    <input type="hidden" name="id" value="<?= $l['id'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
                    <button type="submit" class="btn btn-sm btn-danger" 
                            onclick="return confirm('Are you sure?');">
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

