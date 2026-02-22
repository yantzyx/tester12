# Authentication System Setup - Summary

## ✅ Completed Tasks

### 1. Database Setup
- **Database Created**: `zians`
- **Tables Created**:
  - `customers` - For regular customer accounts
    - Fields: id (PK), username (UNIQUE), password, created_at
  - `admin` - For admin accounts (separate and secure)
    - Fields: id (PK), email (UNIQUE), password, created_at

### 2. Separate Login System
- **Two Login Types**: Customer and Admin
- **Login Page Updated** (`login.php`):
  - Added tabs to select between "Customer Login" and "Admin Login"
  - Customer login uses: username
  - Admin login uses: email
  - Both use password hashing (bcrypt)
  - Separate database table lookups for each type
  - Session variables differentiate user type: `$_SESSION['type']`

### 3. Security Features
- **Admin Protection**: `admin/check_admin.php`
  - Checks if user is logged in as admin
  - Redirects non-admin users to login page
  - Prevents customers from accessing admin dashboard
  
- **Customer Protection**: `check_customer.php`
  - Checks if user is logged in as customer
  - For protecting customer-only pages

- **Password Security**:
  - Minimum 6 characters
  - Must contain: uppercase, lowercase, and numbers
  - Passwords hashed with bcrypt

### 4. Admin Dashboard Protection
- Updated `admin/dashboard.php` to include admin authentication check
- Only users with `$_SESSION['type'] = 'admin'` can access

### 5. Registration Pages
- **Customer Signup**: `signup.php`
  - Creates accounts in `customers` table with username
  - Redirected to use `zians` database

- **Admin Registration**: `admin_register.php` (NEW)
  - Creates admin accounts in `admin` table with email
  - Strong password validation
  - Can be accessed at: `http://localhost/tester/admin_register.php`

### 6. Frontend Updates
- **login.js**: 
  - Added tab switching for customer/admin
  - Sends login type to backend
  - Redirects to appropriate page based on login type
  
- **CSS**: Added tab styling for login type selection

## 🔐 How It Works

### Customer Registration & Login
1. Customer signs up on `signup.php` with **username**
2. Account stored in `customers` table
3. Logs in via "Customer Login" tab on `login.php`
4. Session created with `$_SESSION['type'] = 'customer'`
5. Redirected to `index.php` or customer dashboard

### Admin Registration & Login
1. Admin registers on `admin_register.php` with **email**
2. Account stored in `admin` table with UNIQUE email constraint
3. Logs in via "Admin Login" tab on `login.php`
4. Session created with `$_SESSION['type'] = 'admin'`
5. Redirected to `admin/dashboard.php`
6. Admin dashboard is protected - only admins can access

## 📝 Database Connection
All PHP files updated to use:
```php
$conn = new mysqli('localhost', 'root', '', 'zians');
```

## 🚀 Testing

### Create an Admin Account
```
URL: http://localhost/tester/admin_register.php
Email: admin@example.com
Password: Admin123
```

### Login as Admin
```
URL: http://localhost/tester/login.php
Tab: Admin Login
Email: admin@example.com
Password: Admin123
```

### Create a Customer Account
```
URL: http://localhost/tester/signup.php
Username: john_doe
Password: Password123
```

### Login as Customer
```
URL: http://localhost/tester/login.php
Tab: Customer Login
Username: john_doe
Password: Password123
```

## ⚠️ Important Notes
- Customers using the customer login **cannot** access the admin dashboard
- Admins can only login with email (not username)
- Customers can only login with username (not email)
- Both tables have UNIQUE constraints preventing duplicate credentials
- All passwords are hashed with bcrypt for security
