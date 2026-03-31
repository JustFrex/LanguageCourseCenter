<?php include __DIR__ . '/../header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-person-workspace text-success"></i> Workload by Lecturer</h2>
    <a href="index.php?controller=report" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover table-striped mb-0 align-middle">
            <thead class="table-success text-dark">
                <tr>
                    <th class="ps-4">Lecturer Name</th>
                    <th class="text-center">Assigned Classes</th>
                    <th class="text-end pe-4">Workload Share</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // Calculate total classes to determine percentages
                $totalClasses = array_sum(array_column($data, 'class_count')); 
                ?>

                <?php foreach ($data as $row): ?>
                <?php 
                    $percent = $totalClasses > 0 ? round(($row['class_count'] / $totalClasses) * 100, 1) : 0;
                    
                    // Visual logic: Highlight if workload is high (e.g., > 5 classes)
                    $badgeClass = $row['class_count'] > 5 ? 'bg-danger' : ($row['class_count'] == 0 ? 'bg-secondary' : 'bg-success');
                ?>
                <tr>
                    <td class="ps-4 fw-bold">
                        <?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?>
                    </td>
                    
                    <td class="text-center">
                        <span class="badge <?= $badgeClass ?> rounded-pill px-3" style="font-size: 1em;">
                            <?= $row['class_count'] ?>
                        </span>
                        <?php if($row['class_count'] == 0): ?>
                            <small class="text-muted d-block mt-1">Available</small>
                        <?php endif; ?>
                    </td>
                    
                    <td class="text-end pe-4">
                        <div class="d-flex align-items-center justify-content-end gap-2">
                            <div class="progress" style="width: 100px; height: 6px;">
                                <div class="progress-bar bg-success" role="progressbar" style="width: <?= $percent ?>%"></div>
                            </div>
                            <small class="text-muted w-25"><?= $percent ?>%</small>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>

