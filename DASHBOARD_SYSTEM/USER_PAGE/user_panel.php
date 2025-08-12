<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: ../LOGIN/index.php');
    exit();
}
// Only start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user'])) {
    header('Location: ../LOGIN/index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Panel</title>
    <link rel="stylesheet" href="user_style.css">
</head>
<body>
    <div class="user-container">
        <aside class="sidebar">
            <div class="sidebar-profile">
                <span class="profile-name">User</span>
            </div>
            <nav class="sidebar-nav">
                <button class="nav-btn active" onclick="showPanel('dashboard')">Dashboard</button>
                <button class="nav-btn" onclick="showPanel('tests')">Tests</button>
                <button class="nav-btn" onclick="showPanel('grades')">Grades</button>
                <button class="nav-btn" onclick="showPanel('message')">Message</button>
                <button class="nav-btn" onclick="showPanel('account')">Account Profile</button>
            </nav>
        </aside>
        <main class="main-content">
            <header class="topbar">
                <div class="topbar-left"></div>
                <div class="topbar-right">
                    <span class="icon gear" title="Settings"></span>
                    <span class="icon bell" title="Notifications"></span>
                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="User" class="profile-pic-small">
                    <a href="../LOGIN/index.php" class="logout-btn" title="Logout">Logout</a>
                </div>
            </header>
            <section id="panel-dashboard" class="panel-content active">
                <h2>Dashboard</h2>
                <div class="dashboard-welcome">Welcome, User!</div>
            </section>
            <section id="panel-tests" class="panel-content">
                <h2>Tests</h2>
                <div class="tests-placeholder">Your available tests will appear here.</div>
            </section>
            <section id="panel-grades" class="panel-content">
                <h2>Grades</h2>
                <div class="grades-placeholder">Your grades will appear here.</div>
            </section>
            <section id="panel-message" class="panel-content">
                <h2>Messages</h2>
                <div class="message-placeholder">No messages yet.</div>
            </section>
            <section id="panel-account" class="panel-content">
                <h2>Account Profile</h2>
                <div class="account-placeholder">Profile details here.</div>
            </section>
        </main>
    </div>
    <script>
    function showPanel(panel) {
        document.querySelectorAll('.panel-content').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('panel-' + panel).classList.add('active');
        const btns = document.querySelectorAll('.nav-btn');
        if(panel === 'dashboard') btns[0].classList.add('active');
        if(panel === 'tests') btns[1].classList.add('active');
        if(panel === 'grades') btns[2].classList.add('active');
        if(panel === 'message') btns[3].classList.add('active');
        if(panel === 'account') btns[4].classList.add('active');
    }
    </script>
</body>
</html>
