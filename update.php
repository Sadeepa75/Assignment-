<?php
// Include config and session helpers
require_once 'config.php';
require_once 'session.php';

// Validate session login
check_admin_login();

$message = '';
$message_type = '';
$student = null;
$nic_param = '';

// Check if NIC is supplied via GET (e.g., from Search page links) or POST search
if (isset($_GET['nic'])) {
    $nic_param = trim($_GET['nic']);
} elseif (isset($_POST['search_nic'])) {
    $nic_param = trim($_POST['search_nic']);
}

// Fetch student details if NIC is provided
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

// Handle details update submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $nic = trim($_POST['nic']);
    $name = trim($_POST['name']);
    $gender = $_POST['gender'] ?? '';
    $address = trim($_POST['address']);
    $contact_no = trim($_POST['contact_no']);
    $email = trim($_POST['email']);
    $course = $_POST['course'] ?? '';
    
    if (empty($nic) || empty($name) || empty($gender) || empty($address) || empty($contact_no) || empty($email) || empty($course)) {
        $message = 'All fields are required to update student details.';
        $message_type = 'danger';
        // Keep student data array to re-populate on failure
        $student = $_POST;
    } else {
        // Execute update statement
        $stmt_update = $conn->prepare("UPDATE students SET name = ?, gender = ?, address = ?, contact_no = ?, email = ?, course = ? WHERE nic = ?");
        $stmt_update->bind_param("sssssss", $name, $gender, $address, $contact_no, $email, $course, $nic);
        
        if ($stmt_update->execute()) {
            $message = "Student profile for NIC <strong>" . htmlspecialchars($nic) . "</strong> updated successfully!";
            $message_type = 'success';
            
            // Re-fetch updated details
            $stmt_fetch = $conn->prepare("SELECT * FROM students WHERE nic = ?");
            $stmt_fetch->bind_param("s", $nic);
            $stmt_fetch->execute();
            $student = $stmt_fetch->get_result()->fetch_assoc();
            $stmt_fetch->close();
        } else {
            $message = "Failed to update details: " . $conn->error;
            $message_type = 'danger';
            $student = $_POST;
        }
        $stmt_update->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student - Apex Campus</title>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Atmospheric design accents -->
    <div class="atmosphere-glow"></div>
    <div class="atmosphere-glow-2"></div>

    <!-- Navigation Menu Sidebar -->
    <?php include 'navbar.php'; ?>

    <!-- Main Workspace -->
    <div class="main-content">
        <div class="content-header">
            <div class="content-subtitle">Student Management</div>
            <h1 class="content-title">Update Student Records</h1>
        </div>

        <!-- Success/Error Notification -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <i class="fa-solid <?php echo ($message_type === 'success') ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>" style="margin-right: 10px;"></i>
                <span><?php echo $message; ?></span>
            </div>
        <?php endif; ?>

        <!-- Step 1: NIC Lookup (Shown if student is not fetched yet) -->
        <?php if ($student === null): ?>
            <div class="glass-container" style="max-width: 600px;">
                <div class="glass-container-header">
                    <h2 class="glass-container-title">
                        <i class="fa-solid fa-id-card" style="color: var(--color-primary); margin-right: 8px;"></i>
                        Enter Student NIC Number
                    </h2>
                </div>
                
                <form action="update.php" method="POST" autocomplete="off">
                    <div class="form-group">
                        <label class="form-label" for="search_nic">Student NIC Number</label>
                        <input type="text" id="search_nic" name="search_nic" class="form-input" placeholder="e.g. 199923456789 or 991234567V" required>
                        <span style="font-size: 0.8rem; color: var(--text-muted); display: block; margin-top: 6px;">
                            We will load the student profile associated with this primary key ID.
                        </span>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-arrows-rotate" style="margin-right: 8px;"></i> Load Profile Details
                    </button>
                </form>
            </div>
        <?php else: ?>
            <!-- Step 2: Render Update Fields Form (Pre-populated) -->
            <div class="glass-container">
                <div class="glass-container-header" style="display: flex; justify-content: space-between; align-items: center;">
                    <h2 class="glass-container-title">
                        <i class="fa-solid fa-user-pen" style="color: var(--color-primary); margin-right: 8px;"></i>
                        Modifying Profile: <?php echo htmlspecialchars($student['name']); ?>
                    </h2>
                    <a href="update.php" class="btn btn-secondary" style="padding: 8px 16px; font-size: 0.85rem;">
                        <i class="fa-solid fa-magnifying-glass" style="margin-right: 6px;"></i> Look Up Different NIC
                    </a>
                </div>

                <form action="update.php" method="POST" autocomplete="off">
                    <input type="hidden" name="update_profile" value="1">
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
                        <!-- Left Column -->
                        <div>
                            <div class="form-group">
                                <label class="form-label" for="nic">National Identity Card (NIC) <span style="color: var(--text-muted);">(Primary Key - Read Only)</span></label>
                                <input type="text" id="nic" name="nic" class="form-input" style="background-color: rgba(255,255,255,0.03); color: var(--text-secondary); cursor: not-allowed;" value="<?php echo htmlspecialchars($student['nic']); ?>" readonly>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="name">Full Name <span style="color: var(--color-danger);">*</span></label>
                                <input type="text" id="name" name="name" class="form-input" value="<?php echo htmlspecialchars($student['name']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Gender <span style="color: var(--color-danger);">*</span></label>
                                <div class="radio-group">
                                    <label class="radio-option">
                                        <input type="radio" name="gender" value="Male" <?php echo ($student['gender'] === 'Male') ? 'checked' : ''; ?> required>
                                        <span class="radio-custom"></span>
                                        <span>Male</span>
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="gender" value="Female" <?php echo ($student['gender'] === 'Female') ? 'checked' : ''; ?>>
                                        <span class="radio-custom"></span>
                                        <span>Female</span>
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="gender" value="Other" <?php echo ($student['gender'] === 'Other') ? 'checked' : ''; ?>>
                                        <span class="radio-custom"></span>
                                        <span>Other</span>
                                    </label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="course">Select Enrollment Course <span style="color: var(--color-danger);">*</span></label>
                                <select id="course" name="course" class="form-input" required>
                                    <option value="" disabled>-- Select a Course --</option>
                                    <option value="Diploma in Information & Communication Technology" <?php echo ($student['course'] === 'Diploma in Information & Communication Technology') ? 'selected' : ''; ?>>Diploma in Information & Communication Technology</option>
                                    <option value="Diploma in Web Application Development" <?php echo ($student['course'] === 'Diploma in Web Application Development') ? 'selected' : ''; ?>>Diploma in Web Application Development</option>
                                    <option value="BSc (Hons) in Software Engineering" <?php echo ($student['course'] === 'BSc (Hons) in Software Engineering') ? 'selected' : ''; ?>>BSc (Hons) in Software Engineering</option>
                                    <option value="BSc (Hons) in Computer Science" <?php echo ($student['course'] === 'BSc (Hons) in Computer Science') ? 'selected' : ''; ?>>BSc (Hons) in Computer Science</option>
                                    <option value="Higher National Diploma in Information Technology" <?php echo ($student['course'] === 'Higher National Diploma in Information Technology') ? 'selected' : ''; ?>>Higher National Diploma in Information Technology</option>
                                    <option value="Bachelor of Business Administration" <?php echo ($student['course'] === 'Bachelor of Business Administration') ? 'selected' : ''; ?>>Bachelor of Business Administration</option>
                                </select>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div>
                            <div class="form-group">
                                <label class="form-label" for="contact_no">Contact Number <span style="color: var(--color-danger);">*</span></label>
                                <input type="tel" id="contact_no" name="contact_no" class="form-input" value="<?php echo htmlspecialchars($student['contact_no']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="email">Email Address <span style="color: var(--color-danger);">*</span></label>
                                <input type="email" id="email" name="email" class="form-input" value="<?php echo htmlspecialchars($student['email']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="address">Permanent Address <span style="color: var(--color-danger);">*</span></label>
                                <textarea id="address" name="address" class="form-input" required><?php echo htmlspecialchars($student['address']); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-floppy-disk" style="margin-right: 8px;"></i> Save Changes
                        </button>
                        <a href="search.php" class="btn btn-secondary">
                            <i class="fa-solid fa-arrow-left" style="margin-right: 8px;"></i> Back to Directory
                        </a>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
