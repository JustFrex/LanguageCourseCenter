<?php include __DIR__ . '/../header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-bar-chart-line-fill text-primary"></i> Workload by Level</h2>
    <a href="index.php?controller=report" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <table class="table table-hover table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th class="ps-4">Difficulty Level</th>
                    <th class="text-center">Total Groups</th>
                    <th class="text-end pe-4">Share</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // Calculate total for percentage
                $totalGroups = array_sum(array_column($data, 'group_count')); 
                ?>
                
                <?php foreach ($data as $row): ?>
                <?php 
                    $percent = $totalGroups > 0 ? round(($row['group_count'] / $totalGroups) * 100, 1) : 0;
                ?>
                <tr>
                    <td class="ps-4 fw-bold"><?= htmlspecialchars($row['level']) ?></td>
                    <td class="text-center">
                        <span class="badge bg-primary rounded-pill px-3">
                            <?= $row['group_count'] ?>
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex align-items-center justify-content-end gap-2">
                            <div class="progress" style="width: 100px; height: 6px;">
                                <div class="progress-bar" role="progressbar" style="width: <?= $percent ?>%"></div>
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

