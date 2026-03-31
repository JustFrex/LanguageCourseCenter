<?php include __DIR__ . '/../header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-people-fill text-info"></i> Group Saturation</h2>
        <p class="text-muted mb-0">Enrolled students vs. Group limit.</p>
    </div>
    <a href="index.php?controller=report" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover table-striped mb-0 align-middle">
            <thead class="table-info text-dark">
                <tr>
                    <th class="ps-4">Group</th>
                    <th>Location</th>
                    <th class="text-center">Limit</th>
                    <th class="text-center">Enrolled</th>
                    <th class="text-end pe-4">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $row): ?>
                <?php 
                    // Safety check for 0 capacity
                    $cap = $row['capacity'] > 0 ? $row['capacity'] : 1;
                    $enrolled = $row['enrolled_count'];
                    $percent = round(($enrolled / $cap) * 100);
                    
                    // Colors
                    $color = 'bg-success';
                    if ($percent >= 80) $color = 'bg-warning';
                    if ($percent >= 100) $color = 'bg-danger';
                ?>
                <tr>
                    <td class="ps-4">
                        <span class="fw-bold"><?= htmlspecialchars($row['course_title']) ?></span>
                        <span class="badge bg-secondary ms-1"><?= $row['level'] ?></span>
                        <div class="small text-muted">Group #<?= $row['group_id'] ?></div>
                    </td>
                    
                    <td>
                        <?= $row['room_name'] ? htmlspecialchars($row['room_name']) : '<span class="text-muted small">Online / No Room</span>' ?>
                    </td>
                    
                    <td class="text-center text-muted">
                        <?= $row['capacity'] ?> max
                    </td>
                    
                    <td class="text-center fw-bold">
                        <?= $enrolled ?>
                    </td>

                    <td class="text-end pe-4" style="width: 250px;">
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height: 10px;">
                                <div class="progress-bar <?= $color ?>" role="progressbar" 
                                     style="width: <?= $percent ?>%"></div>
                            </div>
                            <small class="fw-bold <?= ($percent >= 100) ? 'text-danger' : '' ?>">
                                <?= $percent ?>%
                            </small>
                        </div>
                        <?php if($enrolled >= $cap): ?>
                            <small class="text-danger d-block fw-bold" style="font-size: 0.75rem;">CLASS FULL</small>
                        <?php else: ?>
                            <small class="text-muted d-block" style="font-size: 0.75rem;">
                                <?= ($cap - $enrolled) ?> spots open
                            </small>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>

