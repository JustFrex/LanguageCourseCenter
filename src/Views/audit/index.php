<?php include __DIR__ . '/../header.php'; ?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="bi bi-shield-lock-fill"></i>Audit Logs</h2>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Date & Time</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Entity</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $log): ?>
                            <tr>
                                <td class="text-nowrap">
                                    <?= date('M d, Y H:i', strtotime($log['created_at'])) ?>
                                </td>
                                
                                <td>
                                    <?php if ($log['user_email']): ?>
                                            <?= htmlspecialchars($log['user_email']) ?>
                                    <?php else: ?>
                                        <span class="text-muted"><em>(Deleted User)</em></span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php 
                                    $badgeClass = 'secondary';
                                    $action = strtolower($log['action']);
                                    if (strpos($action, 'login') !== false) $badgeClass = 'info text-dark';
                                    if (strpos($action, 'create') !== false) $badgeClass = 'success';
                                    if (strpos($action, 'update') !== false) $badgeClass = 'warning text-dark';
                                    if (strpos($action, 'delete') !== false) $badgeClass = 'danger';
                                    ?>
                                    <span class="badge bg-<?= $badgeClass ?>">
                                        <?= htmlspecialchars(strtoupper($log['action'])) ?>
                                    </span>
                                </td>

                                <td><?= htmlspecialchars(ucfirst($log['entity'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <?php if (empty($logs)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No logs found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../footer.php'; ?>

