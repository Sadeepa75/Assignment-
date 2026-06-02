<?php
// Include configuration and session helpers
require_once 'config.php';
require_once 'session.php';

// Validate session
check_admin_login();

$search_query = '';
$students = [];
$search_submitted = false;

// Handle search query
if (isset($_GET['query'])) {
    $search_query = trim($_GET['query']);
    $search_submitted = true;
    
    if (!empty($search_query)) {
        // Find exact NIC or partial Name match
        $like_query = "%" . $search_query . "%";
        $stmt = $conn->prepare("SELECT * FROM students WHERE nic = ? OR name LIKE ? ORDER BY name ASC");
        $stmt->bind_param("ss", $search_query, $like_query);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $students[] = $row;
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Students - Apex Campus</title>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Ambient backgrounds -->
    <div class="atmosphere-glow"></div>
    <div class="atmosphere-glow-2"></div>

    <!-- Sidebar navigation -->
    <?php include 'navbar.php'; ?>

    <!-- Main Pane -->
    <div class="main-content">
        <div class="content-header">
            <div class="content-subtitle">Student Directory</div>
            <h1 class="content-title">Search Student Profiles</h1>
        </div>

        <div class="glass-container">
            <div class="glass-container-header">
                <h2 class="glass-container-title">
                    <i class="fa-solid fa-magnifying-glass" style="color: var(--color-primary); margin-right: 8px;"></i>
                    Search Directory
                </h2>
            </div>

            <!-- Search Form -->
            <form action="search.php" method="GET" class="search-box">
                <input type="text" name="query" class="form-input" placeholder="Search by Student NIC or Name..." value="<?php echo htmlspecialchars($search_query); ?>" required>
                <button type="submit" class="btn btn-primary" style="padding: 14px 24px;">
                    <i class="fa-solid fa-magnifying-glass" style="margin-right: 8px;"></i> Search
                </button>
                <?php if ($search_submitted): ?>
                    <a href="search.php" class="btn btn-secondary" style="padding: 14px 24px;">
                        <i class="fa-solid fa-xmark"></i> Clear
                    </a>
                <?php endif; ?>
            </form>

            <!-- Results Output -->
            <?php if ($search_submitted): ?>
                <div style="margin-top: 30px;">
                    <h3 style="font-size: 1.1rem; margin-bottom: 15px; color: var(--text-secondary);">
                        Search Results for "<strong><?php echo htmlspecialchars($search_query); ?></strong>" 
                        <span style="font-size: 0.9rem; font-weight: normal; color: var(--text-muted); margin-left: 8px;">
                            (Found <?php echo count($students); ?> record<?php echo count($students) == 1 ? '' : 's'; ?>)
                        </span>
                    </h3>

                    <?php if (empty($students)): ?>
                        <div style="text-align: center; padding: 50px 0; border: 1px dashed var(--border-color); border-radius: 12px; color: var(--text-muted);">
                            <i class="fa-solid fa-user-slash" style="font-size: 3rem; margin-bottom: 15px; display: block;"></i>
                            No students matched your search criteria. Please double check the NIC or Name.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="custom-table">
                                <thead>
                                    <tr>
                                        <th>NIC (ID)</th>
                                        <th>Full Name</th>
                                        <th>Gender</th>
                                        <th>Course Enrolled</th>
                                        <th>Contact / Email</th>
                                        <th>Address</th>
                                        <th style="text-align: center;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($students as $student): ?>
                                        <tr>
                                            <td style="font-family: monospace; font-size: 0.9rem; color: var(--text-secondary);">
                                                <strong><?php echo htmlspecialchars($student['nic']); ?></strong>
                                            </td>
                                            <td><strong><?php echo htmlspecialchars($student['name']); ?></strong></td>
                                            <td><?php echo htmlspecialchars($student['gender']); ?></td>
                                            <td style="font-size: 0.85rem; color: var(--color-primary); font-weight: 500;">
                                                <?php echo htmlspecialchars($student['course']); ?>
                                            </td>
                                            <td style="font-size: 0.85rem; line-height: 1.4;">
                                                <i class="fa-solid fa-phone" style="font-size: 0.75rem; color: var(--text-muted); margin-right: 4px;"></i> <?php echo htmlspecialchars($student['contact_no']); ?><br>
                                                <i class="fa-solid fa-envelope" style="font-size: 0.75rem; color: var(--text-muted); margin-right: 4px;"></i> <?php echo htmlspecialchars($student['email']); ?>
                                            </td>
                                            <td style="font-size: 0.85rem; color: var(--text-secondary); max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                <?php echo htmlspecialchars($student['address']); ?>
                                            </td>
                                            <td style="text-align: center;">
                                                <div style="display: flex; gap: 8px; justify-content: center;">
                                                    <a href="update.php?nic=<?php echo urlencode($student['nic']); ?>" class="btn btn-secondary" style="padding: 8px 12px; font-size: 0.8rem;" title="Edit Student Profile">
                                                        <i class="fa-solid fa-user-pen" style="color: var(--color-primary);"></i> Edit
                                                    </a>
                                                    <a href="delete.php?nic=<?php echo urlencode($student['nic']); ?>" class="btn btn-secondary" style="padding: 8px 12px; font-size: 0.8rem;" title="Delete Student Profile">
                                                        <i class="fa-solid fa-trash-can" style="color: var(--color-danger);"></i> Delete
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <!-- Friendly search prompt placeholder -->
                <div style="text-align: center; padding: 60px 0; color: var(--text-muted);">
                    <i class="fa-solid fa-address-book" style="font-size: 4rem; margin-bottom: 20px; display: block; background: linear-gradient(to right, #3B82F6, #10B981); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                    <p style="font-size: 1.05rem; font-weight: 500;">Enter a student's NIC or Name in the search field above to query the registry.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
