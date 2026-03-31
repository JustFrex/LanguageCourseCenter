<?php include __DIR__ . '/../header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Payment History</h2>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Student</th>
                    <th>Course / Group</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($enrollments as $row): ?>
                <tr>
                    <td>
                        <div class="fw-bold"><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></div>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['course_title']) ?> 
                        <span class="badge bg-secondary"><?= $row['level'] ?></span>
                        <div class="small text-muted">Group ID: <?= $row['group_id'] ?></div>
                    </td>

                    <td>$<?= number_format($row['price'], 2) ?></td>

                    <td>
                        <?php if ($row['is_paid']): ?>
                            <span class="badge bg-success">PAID</span>
                        <?php else: ?>
                            <span class="badge bg-danger">UNPAID</span>
                        <?php endif; ?>
                    </td>

                    <td class="text-end">
                        
                        <?php if ($row['is_paid']): ?>
                            <form action="index.php?controller=payment&action=toggle" method="POST" style="display:inline-block;">
                                <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
                                
                                <input type="hidden" name="student_id" value="<?= $row['student_id'] ?>">
                                <input type="hidden" name="group_id" value="<?= $row['group_id'] ?>">
                                <input type="hidden" name="amount" value="<?= $row['price'] ?>">
                                <input type="hidden" name="action" value="refund">
                                
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Refund this payment?');">
                                    Refund
                                </button>
                            </form>

                        <?php else: ?>
                            <form action="index.php?controller=payment&action=toggle" method="POST" style="display:inline-block;">
                                <input type="hidden" name="csrf_token" value="<?= CSRF::getToken() ?>">
                                
                                <input type="hidden" name="student_id" value="<?= $row['student_id'] ?>">
                                <input type="hidden" name="group_id" value="<?= $row['group_id'] ?>">
                                <input type="hidden" name="amount" value="<?= $row['price'] ?>">
                                <input type="hidden" name="action" value="pay">
                                
                                <button type="submit" class="btn btn-sm btn-success">
                                    Mark as Paid
                                </button>
                            </form>
                        <?php endif; ?>

                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
