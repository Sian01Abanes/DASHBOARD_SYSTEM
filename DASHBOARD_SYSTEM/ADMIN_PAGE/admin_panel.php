
<?php
// Only start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin'])) {
    header('Location: ../LOGIN/index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
    <div class="admin-container">
        <aside class="sidebar">
            <div class="sidebar-profile">
                <span class="profile-name">Admin</span>
            </div>
            <nav class="sidebar-nav">
                <button class="nav-btn active" onclick="showPanel('dashboard')">Dashboard</button>
                <button class="nav-btn" id="test-btn" onclick="toggleTestMenu()">Test <span id="test-arrow" class="test-arrow-right"><svg width="16" height="16" viewBox="0 0 16 16" style="vertical-align:middle;"><polygon points="4,6 8,11 12,6" fill="#fff"/></svg></span></button>
                <div id="test-submenu" class="sidebar-submenu" style="display:none;">
                  <button class="nav-btn submenu-btn" onclick="showPanel('create-edit-test', event)">Create/Edit Test</button>
                  <button class="nav-btn submenu-btn" onclick="showPanel('submissions', event)">Submissions</button>
                </div>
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
                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Admin" class="profile-pic-small">
                    <a href="../LOGIN/index.php" class="logout-btn" title="Logout">Logout</a>
                </div>
            </header>
            <section id="panel-dashboard" class="panel-content active">
                <h2>Dashboard</h2>
                <div class="dashboard-welcome">Welcome, Admin!</div>
            </section>
            <section id="panel-test" class="panel-content">
                <h2>Exam Evaluation</h2>
                <div class="test-card">
                    <div class="test-card-title">3BSIT2</div>
                    <div class="test-card-items">50 Items</div>
                </div>
            </section>
            <section id="panel-create-edit-test" class="panel-content">
                <h2>Create/Edit Test</h2>
                <div class="grades-placeholder">Test creation and editing page.</div>
            </section>
            <section id="panel-submissions" class="panel-content">
                <h2>Submissions</h2>
                <div class="grades-placeholder">Test submissions page.</div>
            </section>
            <section id="panel-grades" class="panel-content">
                <h2>Grades</h2>
                <div class="grades-placeholder">No grades to display.</div>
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
    function showPanel(panel, evt) {
        document.querySelectorAll('.panel-content').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('panel-' + panel).classList.add('active');
        const btns = document.querySelectorAll('.nav-btn');
        // Main nav
        if(panel === 'dashboard') btns[0].classList.add('active');
        if(panel === 'test') btns[1].classList.add('active');
        if(panel === 'grades') btns[btns.length-3].classList.add('active');
        if(panel === 'message') btns[btns.length-2].classList.add('active');
        if(panel === 'account') btns[btns.length-1].classList.add('active');
        // Submenu
        if(panel === 'create-edit-test' || panel === 'submissions') {
            btns[1].classList.add('active');
            document.getElementById('test-submenu').style.display = 'block';
            document.getElementById('test-arrow').innerHTML = '<svg width="16" height="16" viewBox="0 0 16 16" style="vertical-align:middle;"><polygon points="4,11 8,6 12,11" fill="#fff"/></svg>';
            if(evt) {
                document.querySelectorAll('.submenu-btn').forEach(b => b.classList.remove('active'));
                evt.target.classList.add('active');
            }
        } else {
            document.querySelectorAll('.submenu-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('test-submenu').style.display = 'none';
            document.getElementById('test-arrow').innerHTML = '<svg width="16" height="16" viewBox="0 0 16 16" style="vertical-align:middle;"><polygon points="4,6 8,11 12,6" fill="#fff"/></svg>';
        }
    }
    function toggleTestMenu() {
        const submenu = document.getElementById('test-submenu');
        const arrow = document.getElementById('test-arrow');
        if(submenu.style.display === 'block') {
            submenu.style.display = 'none';
            arrow.innerHTML = '<svg width="16" height="16" viewBox="0 0 16 16" style="vertical-align:middle;"><polygon points="4,6 8,11 12,6" fill="#fff"/></svg>';
        } else {
            submenu.style.display = 'block';
            arrow.innerHTML = '<svg width="16" height="16" viewBox="0 0 16 16" style="vertical-align:middle;"><polygon points="4,11 8,6 12,11" fill="#fff"/></svg>';
        }
    }
    </script>
</body>
</html>
