<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Course Center</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
            <div class="container">
                <a class="navbar-brand" href="index.php">LingTer</a>

                <div class="navbar-nav">
                    <a class="nav-link" href="index.php?controller=course">Courses</a>
                    <a class="nav-link" href="index.php?controller=lecturer">Lecturers</a>
                    <a class="nav-link" href="index.php?controller=room">Rooms</a>
                    <a class="nav-link" href="index.php?controller=groups">Groups</a>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'student'): ?>
                        <a class="nav-link" href="index.php?controller=groups&action=mySchedule">
                            <i class="bi bi-calendar-check"></i> My Schedule</a>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a class="nav-link" href="index.php?controller=student">Students</a>
                        <a class="nav-link" href="index.php?controller=report">Reports</a>
                        <a class="nav-link" href="index.php?controller=payment">Payments</a>
                        <a class="nav-link" href="index.php?controller=audit">Audit Logs</a>
                    <?php endif; ?>
                </div>

                <div class="ms-auto">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <span class="navbar-text me-3 text-light">
                            Hello, <?= htmlspecialchars($_SESSION['email'] ?? 'User') ?> (<?= $_SESSION['role'] ?? 'guest' ?>)
                        </span>
                        <a class="btn btn-outline-light btn-sm" href="index.php?controller=auth&action=logout">Logout</a>
                    <?php else: ?>
                        <a class="btn btn-outline-light btn-sm" href="index.php?controller=auth&action=login">Login</a>
                        <a class="btn btn-warning btn-sm" href="index.php?controller=auth&action=register">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
        <div class="container">
