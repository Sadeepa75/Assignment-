<?php
// Include configuration and session helpers
require_once 'config.php';
require_once 'session.php';

// If already logged in, redirect to dashboard
check_already_logged_in();

$error_message = '';

// Handle Login Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    
    if (empty($username) || empty($password)) {
        $error_message = 'Please enter both username and password.';
    } else {
        // Prepare statement to prevent SQL injection
        $stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result && $result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            // Verify hashed password
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_id'] = $admin['id'];
                
                header("Location: dashboard.php");
                exit;
            } else {
                $error_message = 'Invalid username or password.';
            }
        } else {
            $error_message = 'Invalid username or password.';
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
    <title>Admin Portal Login - Apex Campus</title>
    <!-- FontAwesome for Premium Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="display: block;">
    <!-- Atmosphere background lights -->
    <div class="atmosphere-glow"></div>
    <div class="atmosphere-glow-2"></div>
    
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="fa-solid fa-graduation-cap"></i> APEX CAMPUS
                </div>
                <div class="login-subtitle">Campus Management Administrator Access</div>
            </div>
            
            <?php if (!empty($error_message)): ?>
                <div class="alert alert-danger">
                    <i class="fa-solid fa-circle-exclamation" style="margin-right: 10px;"></i>
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>
            
            <form action="login.php" method="POST" autocomplete="off">
                <div class="form-group">
                    <label class="form-label" for="username">Administrator Username</label>
                    <input type="text" id="username" name="username" class="form-input" placeholder="e.g. admin" required>
                </div>
                
                <div class="form-group" style="margin-bottom: 30px;">
                    <label class="form-label" for="password">Security Password</label>
                    <input type="password" id="password" name="password" class="form-input" placeholder="Enter password" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fa-solid fa-right-to-bracket" style="margin-right: 8px;"></i> Sign In
                </button>
            </form>
            
            <div style="margin-top: 25px; text-align: center; font-size: 0.85rem; color: var(--text-muted);">
            </div>
        </div>
    </div>
</body>
</html>
