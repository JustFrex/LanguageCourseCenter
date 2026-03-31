<?php include __DIR__ . '/../header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Students Directory</h2>
    <a href="index.php?controller=student&action=create" class="btn btn-primary">Register Student</a>
</div>

<table class="table table-hover">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($students as $s): ?>
        <tr>
            <td><?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name']) ?></td>
            <td><?= htmlspecialchars($s['email']) ?></td>
            <td><?= htmlspecialchars($s['phone']) ?></td>
            
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <td>
                <a href="index.php?controller=student&action=edit&id=<?= $s['id'] ?>" 
                   class="btn btn-sm btn-warning">Edit</a>

                <form action="index.php?controller=student&action=delete" method="POST" style="display:inline-block;">
                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                    
                    <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
                    
                    <button type="submit" class="btn btn-sm btn-danger" 
                            onclick="return confirm('Are you sure? This will delete all enrollments and payments for this student!');">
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
