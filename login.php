<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Login &mdash; Expense Tracker</title>
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<div class="auth-wrap">
    <div class="auth-box">

        <div class="auth-logo">
            <svg width="24" height="24" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 6v6l4 2"/>
            </svg>
            <span>Expense Tracker</span>
        </div>

        <div id="alert" class="alert"></div>

        <!-- Tabs -->
        <div class="tabs">
            <button class="tab active" onclick="switchTab('login')">Login</button>
            <button class="tab" onclick="switchTab('register')">Register</button>
        </div>

        <!-- Login Form -->
        <div id="tab-login" class="form-section active">
            <div class="field">
                <label for="l-email">Email</label>
                <input type="email" id="l-email" placeholder="you@email.com" />
            </div>
            <div class="field">
                <label for="l-password">Password</label>
                <input type="password" id="l-password" placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;" />
            </div>
            <button class="btn btn-primary btn-full" onclick="doLogin()">Login</button>
            <p class="divider">No account? <a href="#" onclick="switchTab('register')">Register here</a></p>
        </div>

        <!-- Register Form -->
        <div id="tab-register" class="form-section">
            <div class="field">
                <label for="r-name">Full Name</label>
                <input type="text" id="r-name" placeholder="Juan Dela Cruz" />
            </div>
            <div class="field">
                <label for="r-email">Email</label>
                <input type="email" id="r-email" placeholder="you@email.com" />
            </div>
            <div class="field">
                <label for="r-password">Password</label>
                <input type="password" id="r-password" placeholder="Min. 6 characters" />
            </div>
            <div class="field">
                <label for="r-confirm">Confirm Password</label>
                <input type="password" id="r-confirm" placeholder="Repeat password" />
            </div>
            <button class="btn btn-primary btn-full" onclick="doRegister()">Create Account</button>
            <p class="divider">Have an account? <a href="#" onclick="switchTab('login')">Login here</a></p>
        </div>

    </div>
</div>

<script>
const alertBox = document.getElementById('alert');

function switchTab(tab) {
    document.querySelectorAll('.tab').forEach((t, i) => {
        t.classList.toggle('active', (i === 0 && tab === 'login') || (i === 1 && tab === 'register'));
    });
    document.getElementById('tab-login').classList.toggle('active', tab === 'login');
    document.getElementById('tab-register').classList.toggle('active', tab === 'register');
    alertBox.className = 'alert';
}

async function doLogin() {
    const email    = document.getElementById('l-email').value.trim();
    const password = document.getElementById('l-password').value;
    if (!email || !password) { showAlert('Please fill in all fields.', 'error'); return; }
    const res = await authCall('api/auth.php?action=login', { email, password });
    if (res) window.location.href = 'index.php';
}

async function doRegister() {
    const full_name = document.getElementById('r-name').value.trim();
    const email     = document.getElementById('r-email').value.trim();
    const password  = document.getElementById('r-password').value;
    const confirm   = document.getElementById('r-confirm').value;
    if (!full_name || !email || !password || !confirm) { showAlert('Please fill in all fields.', 'error'); return; }
    if (password !== confirm) { showAlert('Passwords do not match.', 'error'); return; }
    const res = await authCall('api/auth.php?action=register', { full_name, email, password });
    if (res) window.location.href = 'index.php';
}

async function authCall(url, body) {
    try {
        const res  = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(body),
        });
        const data = await res.json();
        if (data.error) { showAlert(data.error, 'error'); return null; }
        return data;
    } catch (err) {
        showAlert('Network error. Is the server running?', 'error');
        return null;
    }
}

function showAlert(msg, type) {
    alertBox.textContent = msg;
    alertBox.className   = `alert ${type}`;
}

// Allow Enter key to submit
document.addEventListener('keydown', (e) => {
    if (e.key !== 'Enter') return;
    if (document.getElementById('tab-login').classList.contains('active')) doLogin();
    else doRegister();
});
</script>

</body>
</html>
