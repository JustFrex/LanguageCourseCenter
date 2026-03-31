<?php include __DIR__ . '/../header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-cash-coin text-danger"></i> Unpaid Students</h2>
        <p class="text-muted mb-0">List of students who haven't paid yet.</p>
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
                <p>Great! Everyone has paid.</p>
            </div>
        <?php else: ?>

        <table class="table table-hover table-striped mb-0 align-middle">
            <thead class="table-danger text-dark">
                <tr>
                    <th class="ps-4">Student Name</th>
                    <th>Course</th>
                    <th class="text-center">Group ID</th>
                    <th class="text-end pe-4">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $row): ?>
                <tr>
                    <td class="ps-4 fw-bold">
                        <?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?>
                    </td>
                    <td><?= htmlspecialchars($row['course_title']) ?></td>
                    <td class="text-center">#<?= $row['group_id'] ?></td>
                    <td class="text-end pe-4">
                        <span class="badge bg-danger rounded-pill px-3">Unpaid</span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>