<?php
/**
 * Admin Registration Page
 * For creating admin accounts (should be protected in production)
 */

header('Content-Type: text/html; charset=utf-8');

// Handle admin registration via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register_admin') {
    header('Content-Type: application/json');
    require_once 'db_conn.php';
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';
    if (!$username || !$password || !$confirmPassword) {
        echo json_encode(['success' => false, 'message' => 'All fields are required.']);
        exit;
    }
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters.']);
        exit;
    }
    if ($password !== $confirmPassword) {
        echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
        exit;
    }
    // Check for duplicate username
    $sql = "SELECT id FROM admins WHERE username = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if (mysqli_fetch_assoc($result)) {
        echo json_encode(['success' => false, 'message' => 'Username already exists.']);
        exit;
    }
    // Insert new admin
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO admins (username, password) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ss', $username, $hashed);
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Admin registration successful.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registration failed.']);
    }
    exit;
}

// Display registration form
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration - Authentication</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="signup-container">
        <!-- Left side - Form -->
        <div class="form-section">
            <div class="form-wrapper">
                <div class="form-header">
                    <h1>Create Admin Account</h1>
                    <p>Back to <a href="admin_login.php" class="text-link">Login</a></p>
                </div>

                <form id="adminRegisterForm" class="auth-form" method="POST" action="admin_register.php">
                    <input type="hidden" name="action" value="register_admin">
                    
                    <!-- Username Input -->
                    <div class="form-group">
                        <label for="username" class="form-label">Enter username</label>
                        <input 
                            type="text" 
                            id="username" 
                            name="username"
                            placeholder="Enter your username"
                            class="form-input"
                            required
                        >
                    </div>

                    <!-- Password Input -->
                    <div class="form-group">
                        <label for="password" class="form-label">Enter password</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password"
                            placeholder="••••••••••••"
                            class="form-input"
                            required
                        >
                        <small style="color: #666;">Min 6 chars, with uppercase, lowercase & numbers</small>
                    </div>

                    <!-- Confirm Password Input -->
                    <div class="form-group">
                        <label for="confirmPassword" class="form-label">Confirm password</label>
                        <input 
                            type="password" 
                            id="confirmPassword" 
                            name="confirmPassword"
                            placeholder="••••••••••••"
                            class="form-input"
                            required
                        >
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="submit-button">
                        Create Admin Account
                        <svg class="arrow-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" width="16" height="16">
                            <path d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        <!-- Right side - Image (Desktop only) -->
        <div class="image-section">
            <img src="img/slide_login1.jpg" alt="Admin Dashboard" />
        </div>
    </div>

    <script src="js/signup.js"></script>
    <script>
        // Override signup form handling for admin registration
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('adminRegisterForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    handleAdminRegister();
                });
            }
        });

        function handleAdminRegister() {
            const username = document.getElementById('username').value.trim();
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            if (!username || !password || !confirmPassword) {
                showError('All fields are required');
                return;
            }

            if (password.length < 6) {
                showError('Password must be at least 6 characters');
                return;
            }

            if (password !== confirmPassword) {
                showError('Passwords do not match');
                return;
            }

            const formData = new FormData();
            formData.append('action', 'register_admin');
            formData.append('username', username);
            formData.append('password', password);
            formData.append('confirmPassword', confirmPassword);

            fetch('admin_register.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccess('Admin account created successfully! Redirecting...');
                    setTimeout(() => {
                        window.location.href = 'admin_login.php';
                    }, 1500);
                } else {
                    showError(data.message || 'Registration failed');
                }
            })
            .catch(error => {
                console.error('Registration error:', error);
                showError('An error occurred. Please try again.');
            });
        }

        function showError(message) {
            let errorDiv = document.querySelector('.error-message');
            if (!errorDiv) {
                errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.style = 'color:#ff4d4f;background:#222;padding:10px;border-radius:6px;margin-bottom:12px;text-align:center;font-weight:600;';
                document.querySelector('.form-header').after(errorDiv);
            }
            errorDiv.textContent = message;
        }

        function showSuccess(message) {
            let successDiv = document.querySelector('.success-message');
            if (!successDiv) {
                successDiv = document.createElement('div');
                successDiv.className = 'success-message';
                successDiv.style = 'color:#1db954;background:#222;padding:10px;border-radius:6px;margin-bottom:12px;text-align:center;font-weight:600;';
                document.querySelector('.form-header').after(successDiv);
            }
            successDiv.textContent = message;
        }
    </script>
</body>
</html>
