<?php
// Include configuration and session managers
require_once 'config.php';
require_once 'session.php';

// Check login session
check_admin_login();

$message = '';
$message_type = '';
$student = null;
$nic_param = '';
$deleted = false;

// Extract NIC parameter
if (isset($_GET['nic'])) {
    $nic_param = trim($_GET['nic']);
} elseif (isset($_POST['search_nic'])) {
    $nic_param = trim($_POST['search_nic']);
}

// Fetch student profile if NIC is set
if (!empty($nic_param)) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE nic = ?");
    $stmt->bind_param("s", $nic_param);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result && $result->num_rows > 0) {
        $student = $result->fetch_assoc();
    } else {
        $message = "No student found with NIC: <strong>" . htmlspecialchars($nic_param) . "</strong>";
        $message_type = 'danger';
    }
    $stmt->close();
}

// Handle deletion confirmation submit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $nic = trim($_POST['nic']);
    
    if (!empty($nic)) {
        // Execute deletion
        $stmt_delete = $conn->prepare("DELETE FROM students WHERE nic = ?");
        $stmt_delete->bind_param("s", $nic);
        
        if ($stmt_delete->execute()) {
            $message = "Student record with NIC <strong>" . htmlspecialchars($nic) . "</strong> has been permanently deleted from the database.";
            $message_type = 'success';
            $deleted = true;
            $student = null; // Clear student data
        } else {
            $message = "Failed to delete student record: " . $conn->error;
            $message_type = 'danger';
        }
        $stmt_delete->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student Record - Apex Campus</title>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Atmosphere Glows -->
    <div class="atmosphere-glow"></div>
    <div class="atmosphere-glow-2"></div>

    <!-- Navigation Menu Sidebar -->
    <?php include 'navbar.php'; ?>

    <!-- Main Workspace -->
    <div class="main-content">
        <div class="content-header">
            <div class="content-subtitle">Student Management</div>
            <h1 class="content-title" style="color: #F87171;">Delete Student Profile</h1>
        </div>

        <!-- Notification Message Banner -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <i class="fa-solid <?php echo ($message_type === 'success') ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>" style="margin-right: 10px;"></i>
                <span><?php echo $message; ?></span>
            </div>
        <?php endif; ?>

        <!-- Case 1: Search Form (Shown when student record is not loaded) -->
        <?php if ($student === null && !$deleted): ?>
            <div class="glass-container" style="max-width: 600px;">
                <div class="glass-container-header">
                    <h2 class="glass-container-title">
                        <i class="fa-solid fa-user-minus" style="color: var(--color-danger); margin-right: 8px;"></i>
                        Enter Student NIC to Delete
                    </h2>
                </div>
                
                <form action="delete.php" method="POST" autocomplete="off">
                    <div class="form-group">
                        <label class="form-label" for="search_nic">Student NIC Number</label>
                        <input type="text" id="search_nic" name="search_nic" class="form-input" placeholder="e.g. 199923456789 or 991234567V" required>
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block; margin-top: 6px;">
                            Warning: Deletion is a destructive action and cannot be undone.
                        </span>
                    </div>
                    
                    <button type="submit" class="btn btn-danger">
                        <i class="fa-solid fa-trash-can" style="margin-right: 8px;"></i> Load Profile for Deletion
                    </button>
                </form>
            </div>
        <?php elseif ($student !== null): ?>
            <!-- Case 2: Confirmation UI (Student loaded, confirm action) -->
            <div class="glass-container" style="max-width: 700px; border-color: rgba(239, 68, 68, 0.3);">
                <div class="glass-container-header" style="border-bottom: 1px solid rgba(239, 68, 68, 0.2); padding-bottom: 15px;">
                    <h2 class="glass-container-title" style="color: #F87171;">
                        <i class="fa-solid fa-triangle-exclamation" style="margin-right: 8px;"></i>
                        Are you sure you want to delete this profile?
                    </h2>
                </div>

                <div style="margin: 20px 0;">
                    <p style="color: var(--text-secondary); margin-bottom: 20px; font-size: 0.95rem;">
                        Please review the student profile below before confirming the deletion. This record will be permanently erased.
                    </p>

                    <!-- Student Detail summary card -->
                    <div style="background-color: rgba(0,0,0,0.2); border-radius: 12px; padding: 20px; border: 1px solid var(--border-color);">
                        <ul class="detail-list">
                            <li class="detail-item">
                                <span class="detail-label">National Identity Card (NIC)</span>
                                <span class="detail-value" style="font-family: monospace; font-size: 1rem;"><?php echo htmlspecialchars($student['nic']); ?></span>
                            </li>
                            <li class="detail-item">
                                <span class="detail-label">Full Name</span>
                                <span class="detail-value"><?php echo htmlspecialchars($student['name']); ?></span>
                            </li>
                            <li class="detail-item">
                                <span class="detail-label">Gender</span>
                                <span class="detail-value"><?php echo htmlspecialchars($student['gender']); ?></span>
                            </li>
                            <li class="detail-item">
                                <span class="detail-label">Course Enrolled</span>
                                <span class="detail-value" style="color: var(--color-primary);"><?php echo htmlspecialchars($student['course']); ?></span>
                            </li>
                            <li class="detail-item">
                                <span class="detail-label">Email Address</span>
                                <span class="detail-value"><?php echo htmlspecialchars($student['email']); ?></span>
                            </li>
                            <li class="detail-item">
                                <span class="detail-label">Contact Number</span>
                                <span class="detail-value"><?php echo htmlspecialchars($student['contact_no']); ?></span>
                            </li>
                            <li class="detail-item">
                                <span class="detail-label">Address</span>
                                <span class="detail-value" style="text-align: right; max-width: 300px;"><?php echo htmlspecialchars($student['address']); ?></span>
                            </li>
                        </ul>
                    </div>
                </div>

                <form action="delete.php" method="POST">
                    <input type="hidden" name="nic" value="<?php echo htmlspecialchars($student['nic']); ?>">
                    <input type="hidden" name="confirm_delete" value="1">
                    
                    <div class="btn-group">
                        <button type="submit" class="btn btn-danger">
                            <i class="fa-solid fa-trash-can" style="margin-right: 8px;"></i> Yes, Permanently Delete
                        </button>
                        <a href="search.php" class="btn btn-secondary">
                            <i class="fa-solid fa-xmark" style="margin-right: 8px;"></i> Cancel and Go Back
                        </a>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <!-- Case 3: Deletion completed successfully -->
            <div class="glass-container" style="max-width: 600px;">
                <div style="text-align: center; padding: 20px 0;">
                    <i class="fa-solid fa-circle-check" style="font-size: 4rem; color: var(--color-success); margin-bottom: 20px; display: block;"></i>
                    <p style="font-size: 1.1rem; color: var(--text-secondary); margin-bottom: 30px;">What would you like to do next?</p>
                    
                    <div style="display: flex; gap: 15px; justify-content: center;">
                        <a href="delete.php" class="btn btn-primary">
                            <i class="fa-solid fa-user-minus" style="margin-right: 8px;"></i> Delete Another Student
                        </a>
                        <a href="search.php" class="btn btn-secondary">
                            <i class="fa-solid fa-magnifying-glass" style="margin-right: 8px;"></i> Search Directory
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
