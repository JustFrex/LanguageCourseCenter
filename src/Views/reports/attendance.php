<?php include __DIR__ . '/../header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-exclamation-triangle-fill text-warning"></i> Low Attendance Risk</h2>
        <p class="text-muted mb-0">Students with attendance below 80%</p>
    </div>
    <a href="index.php?controller=report" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <?php if (empty($data)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-check-circle display-4 text-success mb-3"></i>
                <p>Great news! No students are below the attendance threshold.</p>
            </div>
        <?php else: ?>
        
        <table class="table table-hover table-striped mb-0 align-middle">
            <thead class="table-warning text-dark">
                <tr>
                    <th class="ps-4">Student Name</th>
                    <th class="text-center">Sessions</th>
                    <th class="text-center">Attendance Rate</th>
                    <th class="text-end pe-4">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $row): ?>
                <?php 
                    $rate = round(($row['present_count'] / $row['total_sessions']) * 100, 1);
                    $missed = $row['total_sessions'] - $row['present_count'];
                ?>
                <tr>
                    <td class="ps-4 fw-bold">
                        <?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?>
                    </td>
                    <td class="text-center">
                        <?= $row['present_count'] ?> / <?= $row['total_sessions'] ?>
                    </td>
                    
                    <td class="text-center">
                        <div class="d-flex align-items-center justify-content-center gap-2">
                            <strong class="text-danger"><?= $rate ?>%</strong>
                        </div>
                    </td>

                    <td class="text-end pe-4">
                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3">
                            Missed <?= $missed ?> classes
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>

