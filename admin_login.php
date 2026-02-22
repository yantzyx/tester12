<?php
// Admin Login Page (separate from customer)
header('Content-Type: text/html; charset=utf-8');

$errorMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'admin_login') {
    require_once 'db_conn.php';
    $username = trim($_POST['email']); // Use email input as username
    $password = $_POST['password'];
    if (empty($username) || empty($password)) {
        echo 'Invalid username or password';
        exit;
    } else {
        $stmt = $conn->prepare('SELECT id, username, password FROM admins WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if (!empty($row['password']) && password_verify($password, $row['password'])) {
                session_start();
                $_SESSION['admin_id'] = $row['id'];
                $_SESSION['admin_username'] = $row['username'];
                $_SESSION['type'] = 'admin';
                echo 'success';
                exit;
            } else {
                echo 'Invalid username or password';
                exit;
            }
        } else {
            echo 'Invalid username or password';
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="form-section">
            <div class="form-wrapper">
                <div class="form-header">
                    <h1>Admin Login</h1>
                </div>
                <?php if (!empty($errorMsg)): ?>
                    <div class="error-message" style="color:#ff4d4f;background:#222;padding:10px;border-radius:6px;margin-bottom:12px;text-align:center;font-weight:600;">
                        <?php echo htmlspecialchars($errorMsg); ?>
                    </div>
                <?php endif; ?>
                <form id="adminLoginForm" class="auth-form" method="POST" action="admin_login.php">
                    <input type="hidden" name="action" value="admin_login">
                    <div class="form-group">
                        <label for="admin_username" class="form-label">Enter username</label>
                        <input type="text" id="admin_username" name="email" placeholder="Enter your username" class="form-input" required style="background:#181818;color:#fff;border:1px solid #333;border-radius:6px;padding:10px;width:100%;margin-top:6px;">
                    </div>
                    <div class="form-group">
                        <label for="admin_password" class="form-label">Enter password</label>
                        <div style="display:flex;align-items:center;">
                            <input type="password" id="admin_password" name="password" placeholder="••••••••••••" class="form-input" required style="flex:1; height:40px;background:#181818;color:#fff;border:1px solid #333;border-radius:6px;padding:10px;">
                            <button type="button" id="showAdminPasswordBtn" style="margin-left:8px; background:#1db954; color:#fff; border:none; border-radius:6px; height:40px; padding:0 16px; font-weight:600; cursor:pointer;">Show</button>
                        </div>
                    </div>
                    <button type="submit" class="submit-button" style="background:#1db954;color:#fff;font-weight:700;border:none;border-radius:6px;padding:12px 0;width:100%;font-size:1.1rem;margin-bottom:18px;cursor:pointer;">Login</button>
                    <div style="margin-top: 1em; text-align: center;">
                        <a href="admin_register.php" class="register-link" style="display:inline-block;background:#ff7f50;color:#fff;font-weight:600;border:none;border-radius:6px;padding:10px 32px;font-size:1rem;box-shadow:0 2px 8px #0002;text-decoration:none;">Register</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
    document.getElementById('showAdminPasswordBtn').onclick = function() {
        var pw = document.getElementById('admin_password');
        if (pw.type === 'password') {
            pw.type = 'text';
            this.textContent = 'Hide';
        } else {
            pw.type = 'password';
            this.textContent = 'Show';
        }
    };
    document.addEventListener('DOMContentLoaded', function () {
        const adminLoginForm = document.getElementById('adminLoginForm');
        const usernameInput = document.getElementById('admin_username');
        const passwordInput = document.getElementById('admin_password');
        if (adminLoginForm) {
            adminLoginForm.addEventListener('submit', function (e) {
                e.preventDefault();
                const username = usernameInput.value.trim();
                const password = passwordInput.value;
                if (!username) {
                    showError('Please enter your username');
                    return;
                }
                if (password.length < 6) {
                    showError('Password must be at least 6 characters');
                    return;
                }
                const formData = new FormData();
                formData.append('action', 'admin_login');
                formData.append('email', username);
                formData.append('password', password);
                fetch('admin_login.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(result => {
                    if (result.trim() === 'success') {
                        window.location.href = 'admin_dashboard.php';
                    } else {
                        showError(result);
                    }
                })
                .catch(error => {
                    showError('An error occurred. Please try again.');
                });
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
    });
    </script>
    <script src="js/admin_login.js"></script>
</body>
</html>
