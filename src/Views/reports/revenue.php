<?php include __DIR__ . '/../header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2><i class="bi bi-graph-up-arrow text-success"></i> Course Revenue</h2>
        <p class="text-muted mb-0">Financial performance based on collected payments.</p>
    </div>
    <a href="index.php?controller=report" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Dashboard
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <?php if (empty($data)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-cash-stack display-4 text-secondary mb-3"></i>
                <p>No enrollment data found to calculate revenue.</p>
            </div>
        <?php else: ?>
        
        <table class="table table-hover table-striped mb-0 align-middle">
            <thead class="table-success text-dark">
                <tr>
                    <th class="ps-4">Course Title</th>
                    <th class="text-center">Price</th>
                    <th class="text-center">Total Enrolled</th>
                    <th class="text-center">Paid Students</th>
                    <th class="text-end pe-4">Total Revenue</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    $grandTotal = 0;
                    foreach ($data as $row) {
                        $grandTotal += $row['total_revenue'];
                    }
                ?>

                <?php foreach ($data as $row): ?>
                <tr>
                    <td class="ps-4 fw-bold">
                        <?= htmlspecialchars($row['title']) ?>
                        <span class="badge bg-secondary ms-1"><?= $row['level'] ?></span>
                    </td>
                    
                    <td class="text-center text-muted">
                        $<?= number_format($row['price'], 2) ?>
                    </td>
                    
                    <td class="text-center text-muted">
                        <?= $row['total_enrolled'] ?>
                    </td>
                    
                    <td class="text-center">
                        <span class="badge bg-success bg-opacity-75">
                            <?= $row['paid_count'] ?>
                        </span>
                    </td>

                    <td class="text-end pe-4 fw-bold text-success">
                        $<?= number_format($row['total_revenue'], 2) ?>
                    </td>
                </tr>
                <?php endforeach; ?>

                <tr class="bg-light fw-bold fs-5">
                    <td colspan="4" class="text-end text-dark text-uppercase pe-3 pt-3 pb-3">
                        Total Revenue:
                    </td>
                    <td class="text-end text-success pe-4 pt-3 pb-3">
                        $<?= number_format($grandTotal, 2) ?>
                    </td>
                </tr>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>

