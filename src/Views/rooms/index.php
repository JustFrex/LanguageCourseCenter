<?php include __DIR__ . '/../header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>All Rooms</h2>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="index.php?controller=room&action=create" class="btn btn-primary">Add New Room</a>
    <?php endif; ?>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Name</th>
            <th>Capacity</th>
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <th>Actions</th>
            <?php endif; ?>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rooms as $room): ?>
            <tr>
                <td><?= htmlspecialchars($room['name']) ?></td>
                <td><?= htmlspecialchars($room['capacity']) ?></td>

                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <td>
                        <a href="index.php?controller=room&action=edit&id=<?= $room['id'] ?>" 
                           class="btn btn-sm btn-warning">Edit</a>
                        <form action="index.php?controller=room&action=delete" method="POST" style="display:inline-block;">
                            <input type="hidden" name="id" value="<?= $room['id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
                            <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('Are you sure? This will affect any groups currently scheduled in this room!');">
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

