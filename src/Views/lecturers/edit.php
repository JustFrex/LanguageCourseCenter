<?php include __DIR__ . '/../header.php'; ?>

<h2>Edit Lecturer</h2>
<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
    </div>
<?php endif; ?>
<form action="index.php?controller=lecturer&action=update" method="POST" class="mt-4">
    <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
    <input type="hidden" name="id" value="<?= $lecturer['id'] ?>">

    <div class="row">
        <div class="col-md-6 mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" 
                   value="<?= htmlspecialchars($lecturer['first_name']) ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" 
                   value="<?= htmlspecialchars($lecturer['last_name']) ?>" required>
        </div>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" 
               value="<?= htmlspecialchars($lecturer['email']) ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Update Lecturer</button>
    <a href="index.php?controller=lecturer" class="btn btn-secondary">Cancel</a>
</form>

<?php include __DIR__ . '/../footer.php'; ?>

