<?php include __DIR__ . '/../header.php'; ?>

<h2>Add New Room</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
    </div>
<?php endif; ?>

<form action="index.php?controller=room&action=store" method="POST" class="mt-4">
    <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">

    <div class="mb-3">
        <label>Room Name</label>
        <input type="text" name="name" class="form-control" 
               placeholder="e.g. Room 101" 
               value="<?= isset($old['name']) ? htmlspecialchars($old['name']) : '' ?>" required>
    </div>

    <div class="mb-3">
        <label>Capacity</label>
        <input type="number" name="capacity" class="form-control" 
               placeholder="e.g. 20" min="1" 
               value="<?= isset($old['capacity']) ? htmlspecialchars($old['capacity']) : '' ?>" required>
    </div>

    <button type="submit" class="btn btn-success">Save Room</button>
    <a href="index.php?controller=room" class="btn btn-secondary">Cancel</a>
</form>

<?php include __DIR__ . '/../footer.php'; ?>
