<?php include __DIR__ . '/../header.php'; ?>

<h2>Edit Room: <?= htmlspecialchars($room['name']) ?></h2>

<form action="index.php?controller=room&action=update" method="POST" class="mt-4">
    <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
    <input type="hidden" name="id" value="<?= $room['id'] ?>">

    <div class="mb-3">
        <label>Room Name</label>
        <input type="text" name="name" class="form-control" 
               value="<?= htmlspecialchars($room['name']) ?>" required>
    </div>

    <div class="mb-3">
        <label>Capacity</label>
        <input type="number" name="capacity" class="form-control" 
               value="<?= htmlspecialchars($room['capacity']) ?>" min="1" required>
    </div>

    <button type="submit" class="btn btn-primary">Update Room</button>
    <a href="index.php?controller=room" class="btn btn-secondary">Cancel</a>
</form>

<?php include __DIR__ . '/../footer.php'; ?>

