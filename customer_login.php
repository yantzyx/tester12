<?php
// Customer Login Page (separate from admin)
header('Content-Type: text/html; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'customer_login') {
    require_once 'db_conn.php';
    header('Content-Type: application/json');
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    if (empty($username) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Username and password are required']);
        exit;
    }
    $stmt = $conn->prepare('SELECT customer_id, name, email, password FROM customer WHERE name = ? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (!empty($row['password']) && password_verify($password, $row['password'])) {
            session_start();
            $_SESSION['user_id'] = $row['customer_id'];
            $_SESSION['type'] = 'customer';
            $_SESSION['username'] = $row['name'];
            $_SESSION['email'] = $row['email'];
            echo json_encode(['success' => true, 'redirect' => 'customer/customer_dashboard.php']);
            exit;
        }
    }
    echo json_encode(['success' => false, 'message' => 'Invalid username or password']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="form-section">
            <div class="form-wrapper">
                <div class="form-header">
                    <h1>CUSTOMER LOGIN</h1>
                </div>
                <form id="customerLoginForm" class="auth-form" method="POST" action="customer_login.php">
                    <input type="hidden" name="action" value="customer_login">
                    <div class="form-group">
                        <label for="customer_username" class="form-label">Enter username</label>
                        <input type="text" id="customer_username" name="username" placeholder="Enter your username" class="form-input" required>
                    </div>
                    <div class="form-group">
                        <label for="customer_password" class="form-label">Enter password</label>
                        <div style="display:flex;align-items:center;">
                            <input type="password" id="customer_password" name="password" placeholder="••••••••••••" class="form-input" required style="flex:1; height:40px;">
                            <button type="button" id="showPasswordBtn" style="margin-left:8px; background:#1db954; color:#fff; border:none; border-radius:6px; height:40px; padding:0 16px; font-weight:600; cursor:pointer;">Show</button>
                        </div>
                    </div>
                    <button type="submit" class="submit-button">Login</button>
                    <div style="margin-top: 1em; text-align: center;">
                        <a href="customer_register.php" class="register-link" style="display:inline-block;background:#ff7f50;color:#fff;font-weight:600;border:none;border-radius:6px;padding:10px 32px;font-size:1rem;box-shadow:0 2px 8px #0002;text-decoration:none;">Register</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="js/customer_login.js"></script>
    <script>
    document.getElementById('showPasswordBtn').onclick = function() {
        var pw = document.getElementById('customer_password');
        if (pw.type === 'password') {
            pw.type = 'text';
            this.textContent = 'Hide';
        } else {
            pw.type = 'password';
            this.textContent = 'Show';
        }
    };
    </script>
</body>
</html>
