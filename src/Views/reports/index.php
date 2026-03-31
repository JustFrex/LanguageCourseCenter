<?php include __DIR__ . '/../header.php'; ?>

<h2 class="mb-4">Reports</h2>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm hover-shadow transition">
            <div class="card-body text-center p-5">
                <i class="bi bi-bar-chart-line-fill text-primary display-4 mb-3"></i>
                <h4 class="card-title">Level Workload</h4>
                <p class="card-text text-muted">Distribution of classes across difficulty levels.</p>
                <a href="index.php?controller=report&action=levels" class="btn btn-outline-success stretched-link">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm hover-shadow transition">
            <div class="card-body text-center p-5">
                <i class="bi bi-person-workspace text-success display-4 mb-3"></i>
                <h4 class="card-title">Lecturer Workload</h4>
                <p class="card-text text-muted">See how many classes each teacher is currently managing.</p>
                <a href="index.php?controller=report&action=lecturers" class="btn btn-outline-success stretched-link">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm hover-shadow transition">
            <div class="card-body text-center p-5">
                <i class="bi bi-exclamation-triangle-fill text-warning display-4 mb-3"></i>
                <h4 class="card-title">At-Risk Students</h4>
                <p class="card-text text-muted">Identify students falling behind due to low attendance (< 80%).</p>
                <a href="index.php?controller=report&action=attendance" class="btn btn-outline-success stretched-link">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm hover-shadow transition">
            <div class="card-body text-center p-5">
                <i class="bi bi-cash-coin text-danger display-4 mb-3"></i>
                <h4 class="card-title">Unpaid Fees</h4>
                <p class="card-text text-muted">Track tuition payments and student debts.</p>
                <a href="index.php?controller=report&action=financial" class="btn btn-outline-success stretched-link">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm hover-shadow transition">
            <div class="card-body text-center p-5">
                <i class="bi bi-people-fill text-info display-4 mb-3"></i>
                <h4 class="card-title">Class Occupancy</h4>
                <p class="card-text text-muted">Check which groups are full and which have empty seats.</p>
                <a href="index.php?controller=report&action=occupancy" class="btn btn-outline-success stretched-link">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm hover-shadow transition">
            <div class="card-body text-center p-5">
                <i class="bi bi-door-open-fill text-primary display-4 mb-3"></i>
                <h4 class="card-title">Room Schedules</h4>
                <p class="card-text text-muted">View timetables organized by classroom location.</p>
                <a href="index.php?controller=report&action=rooms" class="btn btn-outline-success stretched-link">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm hover-shadow transition">
            <div class="card-body text-center p-5">
                <i class="bi bi-calendar-week text-primary display-4 mb-3"></i>
                <h4 class="card-title">Daily Timetable</h4>
                <p class="card-text text-muted">View the master schedule day by day.</p>
                <a href="index.php?controller=report&action=daily" class="btn btn-outline-success stretched-link">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm hover-shadow transition">
            <div class="card-body text-center p-5">
                <i class="bi bi-graph-up-arrow text-success display-4 mb-3"></i>
                <h4 class="card-title">Revenue Analysis</h4>
                <p class="card-text text-muted">Track total earnings per course and overall revenue.</p>
                <a href="index.php?controller=report&action=revenue" class="btn btn-outline-success stretched-link">View Report</a>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        transition: 0.3s;
    }
    .transition {
        transition: 0.3s;
    }
</style>

<?php include __DIR__ . '/../footer.php'; ?>