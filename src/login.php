<?php
session_start();
include 'conn.php';

$error = "";

if (isset($_POST['login'])) {

    $Email = $_POST['email'];
    $Password = $_POST['password'];

    $sql = "SELECT * FROM Users WHERE Email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $Email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($Password, $row['Password'])) {

            if ($row['is_verified'] == 0) {
                $error = "Please verify your email before logging in.";
            } else {
                session_regenerate_id(true);
                $_SESSION['login'] = true;
                $_SESSION['user_id'] = $row['User_id'];
                $_SESSION['name'] = $row['Name'];
                $_SESSION['email'] = $row['Email'];
                $_SESSION['account_type'] = 'user';

                header("Location: index.php");
                exit();
            }
        }
    }

    if ($error == "") {
        $sql = "SELECT * FROM Shelter WHERE Email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $Email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($Password, $row['Password'])) {
                session_regenerate_id(true);
                $_SESSION['login'] = true;
                $_SESSION['shelter_id'] = $row['Shelter_id'];
                $_SESSION['name'] = $row['Shelter_Name'];
                $_SESSION['email'] = $row['Email'];
                $_SESSION['account_type'] = 'shelter';

                header("Location: shelterdashboard.php");
                exit();
            }
        }
    }

    if ($error == "") {
        $sql = "SELECT * FROM Admin WHERE Email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $Email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {

            $ok = false;

            if (password_verify($Password, $row['Password'])) {
                $ok = true;

            } elseif ($Password === $row['Password']) {
                $ok = true;

                $newHash = password_hash($Password, PASSWORD_DEFAULT);
                $up = mysqli_prepare($conn, "UPDATE Admin SET Password = ? WHERE Admin_id = ?");
                mysqli_stmt_bind_param($up, "si", $newHash, $row['Admin_id']);
                mysqli_stmt_execute($up);
            }

            if ($ok) {
                session_regenerate_id(true);
                $_SESSION['login'] = true;
                $_SESSION['admin_id'] = $row['Admin_id'];
                $_SESSION['name'] = $row['Name'];
                $_SESSION['email'] = $row['Email'];
                $_SESSION['account_type'] = 'admin';

                header("Location: admin.php");
                exit();
            }
        }
    }

    if ($error == "") {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KumaCare | Login</title>
    <link rel="stylesheet" href="login.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"
          rel="stylesheet">
</head>
<body>
    <div id="main">
        <div id="left">
            <img src="assets/a.jpeg" alt="">
        </div>

        <div id="right">
            <h1><img src="assets/ku.png" alt="logo" id="logo"></h1>

            <form action="" method="POST">
                <h2>Welcome Back!</h2>
                <p>Login to continue</p>

                <?php if ($error != "") { ?>
                    <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
                <?php } ?>

                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" placeholder="Enter your email" required>
                <br>

                <label for="password">Password</label><br>
                <input type="password" name="password" id="password" placeholder="Enter your password" required>
                <br>

                <button name="login" id="login">Login</button>

                <p id="register">Don't have an account? <a href="Register.php">Register here</a></p>
            </form>
        </div>
    </div>
</body>
</html>