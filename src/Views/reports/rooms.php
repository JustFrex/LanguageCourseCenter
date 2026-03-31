<?php include __DIR__ . '/../header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-door-open-fill text-primary"></i> Room Schedules</h2>
        <p class="text-muted mb-0">Timetable by Room, Day, and Teacher.</p>
    </div>
    <a href="index.php?controller=report" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>
</div>

<?php if (empty($schedule)): ?>
    <div class="alert alert-warning">
        <i class="bi bi-info-circle"></i> No classes have been assigned to rooms yet.
    </div>
<?php else: ?>

    <div class="row">
        <?php foreach ($schedule as $roomName => $days): ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($roomName) ?></h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <?php foreach ($days as $day => $classes): ?>
                            <div class="list-group-item bg-light fw-bold text-uppercase small text-muted border-bottom-0 pt-3">
                                <?= $day ?>
                            </div>
                            
                            <?php foreach ($classes as $class): ?>
                                <div class="list-group-item ps-4">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <div class="fw-bold text-dark">
                                                <?= htmlspecialchars($class['course_title']) ?>
                                                <span class="badge bg-secondary ms-1" style="font-size: 0.7em;"><?= $class['level'] ?></span>
                                            </div>
                                            
                                            <div class="small text-muted mt-1">
                                                <i class="bi bi-person-video3"></i> 
                                                <?= htmlspecialchars($class['teacher_first'] . ' ' . $class['teacher_last']) ?>
                                            </div>
                                        </div>
                                        
                                        <div class="text-end">
                                            <span class="badge bg-light text-dark border">
                                                <?= date('H:i', strtotime($class['start_time'])) ?> - <?= date('H:i', strtotime($class['end_time'])) ?>
                                            </span>
                                            <div class="small text-muted mt-1" style="font-size: 0.75rem;">Grp #<?= $class['group_id'] ?></div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

<?php endif; ?>

<?php include __DIR__ . '/../footer.php'; ?>

