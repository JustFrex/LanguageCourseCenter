<?php include __DIR__ . '/../header.php'; ?>

<h2>Register New Student</h2>

<?php if (isset($error)): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
    </div>
<?php endif; ?>

<form action="index.php?controller=student&action=store" method="POST">
    <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>First Name</label>
            <input type="text" name="first_name" class="form-control" 
                   value="<?= isset($old['first_name']) ? htmlspecialchars($old['first_name']) : '' ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Last Name</label>
            <input type="text" name="last_name" class="form-control" 
                   value="<?= isset($old['last_name']) ? htmlspecialchars($old['last_name']) : '' ?>" required>
        </div>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" 
               value="<?= isset($old['email']) ? htmlspecialchars($old['email']) : '' ?>" required>
    </div>

    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" 
               value="<?= isset($old['phone']) ? htmlspecialchars($old['phone']) : '' ?>" required>
    </div>

    <button type="submit" class="btn btn-success">Register Student</button>
    <a href="index.php?controller=student" class="btn btn-secondary">Cancel</a>
</form>

<?php include __DIR__ . '/../footer.php'; ?>

