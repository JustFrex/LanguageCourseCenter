<?php include __DIR__ . '/../header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-calendar-week text-primary"></i> Master Schedule</h2>
        <p class="text-muted mb-0">All classes organized by day of the week.</p>
    </div>
    <a href="index.php?controller=report" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>
</div>

<?php if (empty($calendar)): ?>
    <div class="alert alert-info text-center py-5">
        <i class="bi bi-calendar-x display-4 mb-3"></i>
        <p>No classes scheduled yet.</p>
    </div>
<?php else: ?>

    <div class="row">
        <?php foreach ($calendar as $dayName => $classes): ?>
            <div class="col-lg-6 mb-4"> <div class="card shadow-sm h-100 border-0">
                    <div class="card-header bg-dark text-white text-center py-3">
                        <h4 class="mb-0 fw-bold text-uppercase"><?= $dayName ?></h4>
                    </div>
                    
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <?php foreach ($classes as $class): ?>
                                <div class="list-group-item p-3 border-start border-5 border-primary mb-1">
                                    <div class="d-flex w-100 justify-content-between align-items-center">
                                        <div class="text-center me-3" style="min-width: 80px;">
                                            <span class="d-block fw-bold fs-5 text-dark">
                                                <?= date('H:i', strtotime($class['start_time'])) ?>
                                            </span>
                                            <span class="d-block small text-muted">
                                                <?= date('H:i', strtotime($class['end_time'])) ?>
                                            </span>
                                        </div>

                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 fw-bold text-primary">
                                                <?= htmlspecialchars($class['course_title']) ?>
                                                <span class="badge bg-secondary ms-1"><?= $class['level'] ?></span>
                                            </h6>
                                            
                                            <div class="small text-muted mb-1">
                                                <i class="bi bi-person-circle"></i> 
                                                <?= htmlspecialchars($class['first_name'] . ' ' . $class['last_name']) ?>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center">
                                                <small class="text-secondary">
                                                    <i class="bi bi-geo-alt-fill"></i> 
                                                    <?= $class['room_name'] ? htmlspecialchars($class['room_name']) : 'No Room' ?>
                                                </small>
                                                <span class="badge bg-light text-dark border">Grp #<?= $class['group_id'] ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

<?php endif; ?>

<?php include __DIR__ . '/../footer.php'; ?>

