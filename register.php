<?php
// Include configuration and session middleware
require_once 'config.php';
require_once 'session.php';

// Validate session
check_admin_login();

$message = '';
$message_type = ''; // 'success' or 'danger'

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nic = trim($_POST['nic']);
    $name = trim($_POST['name']);
    $gender = $_POST['gender'] ?? '';
    $address = trim($_POST['address']);
    $contact_no = trim($_POST['contact_no']);
    $email = trim($_POST['email']);
    $course = $_POST['course'] ?? '';
    
    // Server-side validation
    if (empty($nic) || empty($name) || empty($gender) || empty($address) || empty($contact_no) || empty($email) || empty($course)) {
        $message = 'All fields are mandatory. Please fill in all fields.';
        $message_type = 'danger';
    } else {
        // Check if student with same NIC already exists
        $stmt_check = $conn->prepare("SELECT nic FROM students WHERE nic = ?");
        $stmt_check->bind_param("s", $nic);
        $stmt_check->execute();
        $res_check = $stmt_check->get_result();
        
        if ($res_check && $res_check->num_rows > 0) {
            $message = "A student with NIC number <strong>" . htmlspecialchars($nic) . "</strong> is already registered.";
            $message_type = 'danger';
        } else {
            // Insert new student profile
            $stmt_insert = $conn->prepare("INSERT INTO students (nic, name, gender, address, contact_no, email, course) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt_insert->bind_param("sssssss", $nic, $name, $gender, $address, $contact_no, $email, $course);
            
            if ($stmt_insert->execute()) {
                $message = "Student <strong>" . htmlspecialchars($name) . "</strong> has been registered successfully!";
                $message_type = 'success';
                // Clear values for next registration
                $_POST = array();
            } else {
                $message = "An error occurred during registration: " . $conn->error;
                $message_type = 'danger';
            }
            $stmt_insert->close();
        }
        $stmt_check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Student - Apex Campus</title>
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Atmosphere background -->
    <div class="atmosphere-glow"></div>
    <div class="atmosphere-glow-2"></div>

    <!-- Navigation Sidebar -->
    <?php include 'navbar.php'; ?>

    <!-- Main Content Area -->
    <div class="main-content">
        <div class="content-header">
            <div class="content-subtitle">Student Management</div>
            <h1 class="content-title">New Student Registration</h1>
        </div>

        <div class="glass-container">
            <div class="glass-container-header">
                <h2 class="glass-container-title">
                    <i class="fa-solid fa-user-plus" style="color: var(--color-primary); margin-right: 8px;"></i>
                    Registration Form
                </h2>
            </div>

            <!-- Status Alert Message -->
            <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $message_type; ?>">
                    <i class="fa-solid <?php echo ($message_type === 'success') ? 'fa-circle-check' : 'fa-circle-exclamation'; ?>" style="margin-right: 10px;"></i>
                    <span><?php echo $message; ?></span>
                </div>
            <?php endif; ?>

            <form action="register.php" method="POST" autocomplete="off">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px;">
                    <!-- Left Column -->
                    <div>
                        <div class="form-group">
                            <label class="form-label" for="nic">National Identity Card (NIC) <span style="color: var(--color-danger);">*</span></label>
                            <input type="text" id="nic" name="nic" class="form-input" placeholder="e.g. 199923456789 or 991234567V" value="<?php echo htmlspecialchars($_POST['nic'] ?? ''); ?>" required>
                            <span style="font-size: 0.8rem; color: var(--text-muted); display: block; margin-top: 4px;">Will be used as the Unique Primary Identifier.</span>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="name">Full Name <span style="color: var(--color-danger);">*</span></label>
                            <input type="text" id="name" name="name" class="form-input" placeholder="e.g. John Doe" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Gender <span style="color: var(--color-danger);">*</span></label>
                            <div class="radio-group">
                                <label class="radio-option">
                                    <input type="radio" name="gender" value="Male" <?php echo (($_POST['gender'] ?? '') === 'Male') ? 'checked' : ''; ?> required>
                                    <span class="radio-custom"></span>
                                    <span>Male</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="gender" value="Female" <?php echo (($_POST['gender'] ?? '') === 'Female') ? 'checked' : ''; ?>>
                                    <span class="radio-custom"></span>
                                    <span>Female</span>
                                </label>
                                <label class="radio-option">
                                    <input type="radio" name="gender" value="Other" <?php echo (($_POST['gender'] ?? '') === 'Other') ? 'checked' : ''; ?>>
                                    <span class="radio-custom"></span>
                                    <span>Other</span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="course">Select Enrollment Course <span style="color: var(--color-danger);">*</span></label>
                            <select id="course" name="course" class="form-input" required>
                                <option value="" disabled selected>-- Select a Course --</option>
                                <option value="Diploma in Information & Communication Technology" <?php echo (($_POST['course'] ?? '') === 'Diploma in Information & Communication Technology') ? 'selected' : ''; ?>>Diploma in Information & Communication Technology</option>
                                <option value="Diploma in Web Application Development" <?php echo (($_POST['course'] ?? '') === 'Diploma in Web Application Development') ? 'selected' : ''; ?>>Diploma in Web Application Development</option>
                                <option value="BSc (Hons) in Software Engineering" <?php echo (($_POST['course'] ?? '') === 'BSc (Hons) in Software Engineering') ? 'selected' : ''; ?>>BSc (Hons) in Software Engineering</option>
                                <option value="BSc (Hons) in Computer Science" <?php echo (($_POST['course'] ?? '') === 'BSc (Hons) in Computer Science') ? 'selected' : ''; ?>>BSc (Hons) in Computer Science</option>
                                <option value="Higher National Diploma in Information Technology" <?php echo (($_POST['course'] ?? '') === 'Higher National Diploma in Information Technology') ? 'selected' : ''; ?>>Higher National Diploma in Information Technology</option>
                                <option value="Bachelor of Business Administration" <?php echo (($_POST['course'] ?? '') === 'Bachelor of Business Administration') ? 'selected' : ''; ?>>Bachelor of Business Administration</option>
                            </select>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div>
                        <div class="form-group">
                            <label class="form-label" for="contact_no">Contact Number <span style="color: var(--color-danger);">*</span></label>
                            <input type="tel" id="contact_no" name="contact_no" class="form-input" placeholder="e.g. +94771234567" value="<?php echo htmlspecialchars($_POST['contact_no'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Email Address <span style="color: var(--color-danger);">*</span></label>
                            <input type="email" id="email" name="email" class="form-input" placeholder="e.g. john.doe@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="address">Permanent Address <span style="color: var(--color-danger);">*</span></label>
                            <textarea id="address" name="address" class="form-input" placeholder="Enter student's street address, city, and postal code..." required><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-circle-check" style="margin-right: 8px;"></i> Register Student
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fa-solid fa-rotate-left" style="margin-right: 8px;"></i> Reset Form
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
