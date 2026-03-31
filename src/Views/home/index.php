<?php include __DIR__ . '/../header.php'; ?>

<div class="text-center mb-5">
    <h1 class="display-4">Welcome to LingTer</h1>
</div>

<div class="row">
    
    <div class="col-md-4 mb-4">
        <a href="index.php?controller=course" class="text-decoration-none">
            <div class="card h-100 shadow-sm text-center p-4 hover-card">
                <h3 class="text-dark">Courses</h3>
                <div class="display-1 py-3">📚</div>
                <small class="text-muted">View all available subjects</small>
            </div>
        </a>
    </div>

    <div class="col-md-4 mb-4">
        <a href="index.php?controller=lecturer" class="text-decoration-none">
            <div class="card h-100 shadow-sm text-center p-4 hover-card">
                <h3 class="text-dark">Lecturers</h3>
                <div class="display-1 py-3">👨‍🏫</div>
                <small class="text-muted">View all teachers</small>
            </div>
        </a>
    </div>
    
    <div class="col-md-4 mb-4">
            <a href="index.php?controller=room" class="text-decoration-none">
                <div class="card h-100 shadow-sm text-center p-4 hover-card">
                    <h3 class="text-dark">Rooms</h3>
                    <div class="display-1 py-3">🏢</div>
                    <small class="text-muted">View information about the rooms</small>
                </div>
            </a>
        </div>

    <div class="col-md-4 mb-4">
        <a href="index.php?controller=groups" class="text-decoration-none">
            <div class="card h-100 shadow-sm text-center p-4 hover-card">
                <h3 class="text-dark">Groups</h3>
                <div class="display-1 py-3">📅</div>
                <small class="text-muted">View the master schedule</small>
            </div>
        </a>
    </div>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'student'): ?>
    <div class="col-md-4 mb-4">
        <a href="index.php?controller=groups&action=mySchedule" class="text-decoration-none">
            <div class="card h-100 shadow-sm text-center p-4 hover-card">
                <h3 class="text-primary">My Schedule</h3>
                <div class="display-1 py-3">🗓️</div>
                <small class="text-muted">View your enrolled classes</small>
            </div>
        </a>
    </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        
        <div class="col-md-4 mb-4">
            <a href="index.php?controller=student" class="text-decoration-none">
                <div class="card h-100 shadow-sm text-center p-4 hover-card">
                    <h3 class="text-dark">Students</h3>
                    <div class="display-1 py-3">🎓</div>
                    <small class="text-muted">Manage student profiles</small>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-4">
            <a href="index.php?controller=report" class="text-decoration-none">
                <div class="card h-100 shadow-sm text-center p-4 hover-card">
                    <h3 class="text-dark">Reports</h3>
                    <div class="display-1 py-3">📊</div>
                    <small class="text-muted">View statistics & analytics</small>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-4">
            <a href="index.php?controller=payment" class="text-decoration-none">
                <div class="card h-100 shadow-sm text-center p-4 hover-card">
                    <h3 class="text-dark">Payments</h3>
                    <div class="display-1 py-3">💰</div>
                    <small class="text-muted">Track financial records</small>
                </div>
            </a>
        </div>
        
        <div class="col-md-4 mb-4">
            <a href="index.php?controller=audit" class="text-decoration-none">
                <div class="card h-100 shadow-sm text-center p-4 hover-card">
                    <h3 class="text-dark">Audit Logs</h3>
                    <div class="display-1 py-3">📝</div>
                    <small class="text-muted">Track audit logs</small>
                </div>
            </a>
        </div>
    <?php endif; ?>

</div>

<style>
    .hover-card {
        transition: transform 0.2s;
    }
    .hover-card:hover {
        transform: translateY(-5px);
        background-color: #f8f9fa;
    }
</style>

<?php include __DIR__ . '/../footer.php'; ?>