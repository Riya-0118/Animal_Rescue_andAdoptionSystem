<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($currentPage)) {
    $currentPage = "";
}

$name = $_SESSION['name'] ?? '';
$fc = explode(" ", trim($name));

$dashboard = "login.php";
if (isset($_SESSION['account_type'])) {
    if ($_SESSION['account_type'] == 'admin') {
        $dashboard = "admin.php";
    } elseif ($_SESSION['account_type'] == 'shelter') {
        $dashboard = "shelterdashboard.php";
    } else {
        $dashboard = "userdashboard.php";
    }
}
?>
<link rel="stylesheet" href="header.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"
          rel="stylesheet">
<header>
    <div id="logo">
        <a href="index.php"><img src="assets/ku.png" alt="logo"></a>
    </div>
    <div id="nav">
        <nav>
            <a href="index.php" class="<?= ($currentPage == 'home') ? 'active' : ''; ?>">Home</a>
            <a href="about.php" class="<?= ($currentPage == 'about') ? 'active' : ''; ?>">About</a>
            <a href="Rescue.php" class="<?= ($currentPage == 'rescue') ? 'active' : ''; ?>">Rescue</a>
            <a href="adoption.php" class="<?= ($currentPage == 'adoption') ? 'active' : ''; ?>">Adoption</a>
            <a href="donation.php" class="<?= ($currentPage == 'donate') ? 'active' : ''; ?>">Donate</a>
            <a href="contact.php" class="<?= ($currentPage == 'contact') ? 'active' : ''; ?>">Contact</a>
        </nav>
    </div>
    <?php if (isset($_SESSION['login'])) { ?>
        <a href="<?php echo $dashboard; ?>">
            <button><?php echo htmlspecialchars($fc[0]); ?></button>
        </a>
    <?php } else { ?>
        <a href="login.php">
            <button>Login</button>
        </a>
    <?php } ?>
</header>