// Admin Login JS

document.addEventListener('DOMContentLoaded', function () {
    const adminLoginForm = document.getElementById('adminLoginForm');
    const emailInput = document.getElementById('admin_email');
    const passwordInput = document.getElementById('admin_password');

    if (adminLoginForm) {
        adminLoginForm.addEventListener('submit', function (e) {
            e.preventDefault();
            handleAdminLoginSubmit();
        });
    }

    function handleAdminLoginSubmit() {
        const email = emailInput.value.trim();
        const password = passwordInput.value;
        if (!email) {
            showError('Please enter your email');
            return;
        }
        if (password.length < 6) {
            showError('Password must be at least 6 characters');
            return;
        }
        const formData = new FormData();
        formData.append('action', 'admin_login');
        formData.append('email', email);
        formData.append('password', password);
        fetch('login.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showSuccess('Login successfully! Redirecting...');
                setTimeout(() => {
                    window.location.href = data.redirect || 'admin/dashboard.php';
                }, 1500);
            } else {
                showError(data.message || 'Login failed');
            }
        })
        .catch(error => {
            showError('An error occurred. Please try again.');
        });
    }

    function showError(message) {
        displayNotification(message, 'error');
    }
    function showSuccess(message) {
        displayNotification(message, 'success');
    }
    function displayNotification(message, type) {
        const existingNotification = document.querySelector('.notification');
        if (existingNotification) existingNotification.remove();
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
        notification.style.cssText = `position: fixed; top: 20px; right: 20px; padding: 1rem 1.5rem; background-color: ${type === 'error' ? '#dc2626' : '#16a34a'}; color: white; border-radius: 0.375rem; font-size: 0.875rem; z-index: 1000; animation: slideIn 0.3s ease-out; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);`;
        document.body.appendChild(notification);
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease-out';
            setTimeout(() => { notification.remove(); }, 300);
        }, 3000);
    }
    if (!document.querySelector('style[data-notification-styles]')) {
        const style = document.createElement('style');
        style.setAttribute('data-notification-styles', 'true');
        style.textContent = `@keyframes slideIn { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } } @keyframes slideOut { from { opacity: 1; transform: translateX(0); } to { opacity: 0; transform: translateX(20px); } }`;
        document.head.appendChild(style);
    }
});
