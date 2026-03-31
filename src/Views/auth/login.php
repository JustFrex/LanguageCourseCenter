<?php include __DIR__ . '/../header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mb-3">Login</h2>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form action="index.php?controller=auth&action=authenticate" method="POST">
            <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
            
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" 
                       value="<?= htmlspecialchars($old_email ?? '') ?>" required autofocus>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            
            <div class="d-grid">
                <button type="submit" class="btn btn-success">Login</button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>

