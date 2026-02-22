<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    require_once 'db_conn.php';
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$name || !$email || !$phone || !$address || !$password) {
        echo json_encode(['success' => false, 'message' => 'All fields are required.']);
        exit;
    }
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters.']);
        exit;
    }
    $sql = "SELECT customer_id FROM customer WHERE email = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if (mysqli_fetch_assoc($result)) {
        echo json_encode(['success' => false, 'message' => 'Email already registered.']);
        exit;
    }
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO customer (name, email, phone, address, password) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'sssss', $name, $email, $phone, $address, $hashed);
    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(['success' => true, 'message' => 'Registration successful.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registration failed.']);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Registration</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="background:#181818; color:#fff;">
    <div class="login-container" style="display:flex;align-items:center;justify-content:center;min-height:100vh;">
        <div class="form-section" style="width:400px;">
            <div class="form-wrapper" style="background:#232323; border-radius:12px; box-shadow:0 2px 16px #0003; padding:32px;">
                <div class="form-header" style="margin-bottom:24px;">
                    <h1 style="color:#fff; font-size:2rem; font-weight:700; text-align:center;">Create an account</h1>
                </div>
                <div style="display:flex;gap:8px;margin-bottom:24px;">
                    <button type="button" style="flex:1;background:#ff7f50;color:#fff;font-weight:700;border:none;border-radius:6px 6px 0 0;padding:12px 0;font-size:1.1rem;box-shadow:0 2px 8px #0002;">CUSTOMER</button>
                </div>
                <form id="customerRegisterForm" class="auth-form" method="POST">
                    <div class="form-group" style="margin-bottom:18px;">
                        <label for="reg_name" class="form-label" style="color:#bdbdbd;">Enter username</label>
                        <input type="text" id="reg_name" name="name" class="form-input" required style="background:#181818;color:#fff;border:1px solid #333;border-radius:6px;padding:10px;width:100%;margin-top:6px;">
                    </div>
                    <div class="form-group" style="margin-bottom:18px;">
                        <label for="reg_email" class="form-label" style="color:#bdbdbd;">Enter email</label>
                        <input type="email" id="reg_email" name="email" class="form-input" required style="background:#181818;color:#fff;border:1px solid #333;border-radius:6px;padding:10px;width:100%;margin-top:6px;">
                    </div>
                    <div class="form-group" style="margin-bottom:18px;">
                        <label for="reg_phone" class="form-label" style="color:#bdbdbd;">Enter phone</label>
                        <input type="text" id="reg_phone" name="phone" class="form-input" required style="background:#181818;color:#fff;border:1px solid #333;border-radius:6px;padding:10px;width:100%;margin-top:6px;">
                    </div>
                    <div class="form-group" style="margin-bottom:18px;">
                        <label for="reg_address" class="form-label" style="color:#bdbdbd;">Enter address</label>
                        <input type="text" id="reg_address" name="address" class="form-input" required style="background:#181818;color:#fff;border:1px solid #333;border-radius:6px;padding:10px;width:100%;margin-top:6px;">
                    </div>
                    <div class="form-group" style="margin-bottom:18px;">
                        <label for="reg_password" class="form-label" style="color:#bdbdbd;">Enter password</label>
                        <input type="password" id="reg_password" name="password" class="form-input" required style="background:#181818;color:#fff;border:1px solid #333;border-radius:6px;padding:10px;width:100%;margin-top:6px;">
                    </div>
                    <div class="form-group" style="margin-bottom:18px;">
                        <label for="reg_confirm" class="form-label" style="color:#bdbdbd;">Confirm password</label>
                        <input type="password" id="reg_confirm" name="confirm_password" class="form-input" required style="background:#181818;color:#fff;border:1px solid #333;border-radius:6px;padding:10px;width:100%;margin-top:6px;">
                    </div>
                    <button type="submit" class="submit-button" style="background:#1db954;color:#fff;font-weight:700;border:none;border-radius:6px;padding:12px 0;width:100%;font-size:1.1rem;margin-bottom:18px;cursor:pointer;">SIGN UP</button>
                    <button type="button" style="background:#232323;color:#fff;border:none;border-radius:6px;padding:10px 0;width:100%;font-size:1rem;margin-bottom:8px;display:flex;align-items:center;justify-content:center;gap:8px;cursor:pointer;">    
                    </button>
                </form>
                <div id="registerMessage" style="margin-top:1em;text-align:center;"></div>
                <div style="margin-top:2em;text-align:center;color:#bdbdbd;font-size:1rem;">
                    Already have an account? <a href='customer_login.php' style='color:#4fd1c5;text-decoration:underline;'>Login</a>
                </div>
            </div>
        </div>
    </div>
    <script>
    document.getElementById('customerRegisterForm').onsubmit = function(e) {
        e.preventDefault();
        var form = this;
        var formData = new FormData(form);
        fetch('customer_register.php', {
            method: 'POST',
            body: formData
        })
        .then(r => r.json())
        .then(data => {
            var msg = document.getElementById('registerMessage');
            if (data.success) {
                alert('Sign up successful!');
                msg.textContent = 'Registration successful! Redirecting to login...';
                setTimeout(function(){ window.location.href = 'customer_login.php'; }, 1500);
            } else {
                msg.textContent = data.message || 'Registration failed.';
            }
        })
        .catch(() => {
            document.getElementById('registerMessage').textContent = 'An error occurred.';
        });
    };
    </script>
</body>
</html>
