<?php
// Include database config and session manager
require_once 'config.php';
require_once 'session.php';

// Validate session
check_admin_login();

// 1. Get total students count
$total_students = 0;
$res_total = $conn->query("SELECT COUNT(*) as total FROM students");
if ($res_total) {
    $row_total = $res_total->fetch_assoc();
    $total_students = $row_total['total'];
}

// 2. Get students by gender
$genders = ['Male' => 0, 'Female' => 0, 'Other' => 0];
$res_gender = $conn->query("SELECT gender, COUNT(*) as count FROM students GROUP BY gender");
if ($res_gender) {
    while ($row = $res_gender->fetch_assoc()) {
        $genders[$row['gender']] = $row['count'];
    }
}

// 3. Get course list count
$courses = [];
$res_courses = $conn->query("SELECT course, COUNT(*) as count FROM students GROUP BY course ORDER BY count DESC LIMIT 5");
if ($res_courses) {
    while ($row = $res_courses->fetch_assoc()) {
        $courses[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Apex Campus</title>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Ambient Background Lighting -->
    <div class="atmosphere-glow"></div>
    <div class="atmosphere-glow-2"></div>

    <!-- Navigation Sidebar -->
    <?php include 'navbar.php'; ?>

    <!-- Main Content Area -->
    <div class="main-content">
        <div class="content-header">
            <div class="content-subtitle">Overview & Control Center</div>
            <h1 class="content-title">Welcome to Apex Campus Portal</h1>
        </div>

        <!-- Quick Stats Row -->
        <div class="dashboard-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-label">Total Enrollment</span>
                    <div class="stat-icon primary">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo $total_students; ?></div>
                <div style="margin-top: 10px; font-size: 0.85rem; color: var(--text-secondary);">
                    Active student profiles in DBMS
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-label">Male Students</span>
                    <div class="stat-icon success">
                        <i class="fa-solid fa-mars"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo $genders['Male']; ?></div>
                <div style="margin-top: 10px; font-size: 0.85rem; color: var(--text-secondary);">
                    Enrolled male students
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <span class="stat-label">Female Students</span>
                    <div class="stat-icon warning">
                        <i class="fa-solid fa-venus"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo $genders['Female']; ?></div>
                <div style="margin-top: 10px; font-size: 0.85rem; color: var(--text-secondary);">
                    Enrolled female students
                </div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 30px;">
            <!-- Instructions and guidelines (Bullet Points requirement) -->
            <div class="glass-container">
                <div class="glass-container-header">
                    <h2 class="glass-container-title">
                        <i class="fa-solid fa-circle-info" style="color: var(--color-primary); margin-right: 8px;"></i>
                        System Instructions & Guidelines
                    </h2>
                </div>
                <p style="color: var(--text-secondary); line-height: 1.6; font-size: 0.95rem;">
                    This student database management platform provides full administrative controls for campus registry management. Please adhere to the following procedures:
                </p>
                <ul class="bullet-list">
                    <li><strong>Unique Primary Key:</strong> Every student profile is uniquely identified using their National Identity Card (NIC) number.</li>
                    <li><strong>Registration:</strong> All registration fields must contain valid information. Avoid duplicates when inserting profiles.</li>
                    <li><strong>Searches:</strong> You can search using exact NIC parameters or perform queries for names.</li>
                    <li><strong>Data Updates:</strong> When modifying a profile, verify the target NIC before confirming changes.</li>
                    <li><strong>Data Disposal:</strong> Student details deletion is permanent. Back up database records if necessary.</li>
                </ul>
            </div>

            <!-- Course Enrollments Breakdown (Dropdown lists verification context) -->
            <div class="glass-container">
                <div class="glass-container-header">
                    <h2 class="glass-container-title">
                        <i class="fa-solid fa-chart-pie" style="color: var(--color-success); margin-right: 8px;"></i>
                        Top Course Enrollments
                    </h2>
                </div>
                
                <?php if (empty($courses)): ?>
                    <div style="text-align: center; padding: 40px 0; color: var(--text-muted);">
                        <i class="fa-solid fa-graduation-cap" style="font-size: 2.5rem; margin-bottom: 12px; display: block;"></i>
                        No student registration data found.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>Course Name</th>
                                    <th style="text-align: right;">Enrolled Students</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($courses as $c): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($c['course']); ?></strong></td>
                                        <td style="text-align: right; color: var(--color-primary); font-weight: 600;">
                                            <?php echo htmlspecialchars($c['count']); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
