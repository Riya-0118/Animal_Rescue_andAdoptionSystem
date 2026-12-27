<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$User_Name = $_SESSION['name'] ?? 'User';
$sidebarInitial = strtoupper(substr($User_Name, 0, 1));

if (!isset($activePage)) {
    $activePage = "";
}
?>

<style>
:root {
    --green: #2E7D32;
    --green-dark: #1f5d25;
    --green-light: #e8f5e9;
    --bg: #f1f5f1;
    --text: #1f2d1f;
    --muted: #6b7a6b;
    --border: #e3ebe3;
}

* {
    box-sizing: border-box;
    font-family: Poppins, Arial, sans-serif;
}

body {
    margin: 0;
    background: var(--bg);
    color: var(--text);
}

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    z-index: 100;
    width: 260px;
    height: 100vh;
    padding: 20px;
    background: var(--green);
    color: white;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    transition: transform 0.3s ease;
}

.brand {
    display: flex;
    align-items: center;
    gap: 10px;
    height: 42px;
    padding-left: 52px;
    font-size: 20px;
    font-weight: 600;
}

.profile {
    text-align: center;
    padding: 28px 0 22px;
    border-bottom: 1px solid rgba(255,255,255,0.2);
}

.avatar {
    width: 72px;
    height: 72px;
    margin: 0 auto 12px;
    border-radius: 50%;
    background: white;
    color: var(--green);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    font-weight: 600;
}

.profile h3 {
    font-size: 16px;
    font-weight: 600;
}

.profile p {
    margin-top: 3px;
    font-size: 12px;
    opacity: 0.8;
}

.menu {
    flex: 1;
    margin-top: 20px;
}

.menu a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    margin-bottom: 6px;
    color: rgba(255,255,255,0.88);
    border-radius: 10px;
    font-size: 14px;
    text-decoration: none;
    transition: 0.2s;
}

.menu a i {
    width: 20px;
    text-align: center;
}

.menu a:hover {
    background: rgba(255,255,255,0.14);
    color: white;
}

.menu a.active {
    background: white;
    color: var(--green);
    font-weight: 600;
}

.logout-btn {
    display: block;
    padding: 11px;
    background: transparent;
    color: white;
    border: 1px solid rgba(255,255,255,0.6);
    border-radius: 10px;
    font-size: 14px;
    text-align: center;
    text-decoration: none;
    transition: 0.2s;
}

.logout-btn:hover {
    background: white;
    color: var(--green);
}

.menu-btn {
    position: fixed;
    top: 20px;
    left: 20px;
    z-index: 200;
    width: 42px;
    height: 42px;
    background: white;
    color: var(--green);
    border: 1px solid var(--border);
    border-radius: 10px;
    font-size: 20px;
    cursor: pointer;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

#content {
    margin-left: 260px;
    width: calc(100% - 260px);
    min-height: 100vh;
    padding: 30px 40px 40px;
    transition: margin-left 0.3s ease, width 0.3s ease;
}

.page-title {
    font-size: 26px;
    font-weight: 600;
}

.welcome {
    margin: 4px 0 28px;
    font-size: 14px;
    color: var(--muted);
}

.panel {
    padding: 22px 24px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 14px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    padding: 12px;
    background: #f6faf6;
    color: var(--muted);
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    text-align: left;
    white-space: nowrap;
}

td {
    padding: 12px;
    border-bottom: 1px solid var(--border);
    font-size: 14px;
}

tbody tr:hover td {
    background: #f9fcf9;
}

.badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

.badge.pending {
    background: #fff3cd;
    color: #856404;
}

.badge.approved {
    background: #d4edda;
    color: #155724;
}

.badge.rejected {
    background: #f8d7da;
    color: #721c24;
}

.empty {
    padding: 40px 10px;
    text-align: center;
    color: var(--muted);
}

.link-small {
    color: var(--green);
    text-decoration: none;
}

.link-small:hover {
    text-decoration: underline;
}

@media (max-width: 600px) {
    #content {
        padding: 80px 15px 25px;
    }

    table {
        min-width: 520px;
    }
}
</style>

<div class="sidebar">
    <a href="index.php" style="text-decoration:none; color:white;">
    <div class="brand">
        <i class="fa-solid fa-paw"></i>
        KumaCare
    </div>
    </a>
    <div class="profile">
        <div class="avatar">
            <?php echo htmlspecialchars($sidebarInitial); ?>
        </div>

        <h3><?php echo htmlspecialchars(ucwords($User_Name)); ?></h3>
        <p>Adopter / Rescuer</p>
    </div>

    <div class="menu">

        <a href="userdashboard.php"
           class="<?php echo ($activePage == 'dashboard') ? 'active' : ''; ?>">
            <i class="fa-solid fa-table-columns"></i>
            Dashboard
        </a>

        <a href="mydonation.php"
           class="<?php echo ($activePage == 'donation') ? 'active' : ''; ?>">
            <i class="fa-solid fa-heart"></i>
            My Donations
        </a>

        <a href="myadoption.php"
           class="<?php echo ($activePage == 'adoption') ? 'active' : ''; ?>">
            <i class="fa-solid fa-paw"></i>
            My Adoption Requests
        </a>

        <a href="myrescue.php"
           class="<?php echo ($activePage == 'rescue') ? 'active' : ''; ?>">
            <i class="fa-solid fa-truck-medical"></i>
            My Rescue Requests
        </a>

        <a href="myprofile.php"
           class="<?php echo ($activePage == 'profile') ? 'active' : ''; ?>">
            <i class="fa-solid fa-user"></i>
            My Profile
        </a>

    </div>

    <a href="logout.php" class="logout-btn">
        <i class="fa-solid fa-right-from-bracket"></i>
        Logout
    </a>

</div>

