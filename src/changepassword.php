<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "conn.php";

$User_id = (int) $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (
        empty($current_password) ||
        empty($new_password) ||
        empty($confirm_password)
    ) {
        echo "<script>alert('All password fields are required.'); window.location='myprofile.php';</script>";
        exit();
    }

    if (strlen($new_password) < 8) {
        echo "<script>alert('Password must contain at least 8 characters.'); window.location='myprofile.php';</script>";
        exit();
    }

    if ($new_password !== $confirm_password) {
        echo "<script>alert('New passwords do not match.'); window.location='myprofile.php';</script>";
        exit();
    }

    if ($current_password === $new_password) {
        echo "<script>alert('New password must be different from current password.'); window.location='myprofile.php';</script>";
        exit();
    }

    $sql = "SELECT Password FROM Users
            WHERE User_id = '$User_id'";

    $result = mysqli_query($conn, $sql);

    if (!$result || mysqli_num_rows($result) == 0) {
        echo "<script>alert('User not found.'); window.location='myprofile.php';</script>";
        exit();
    }

    $row = mysqli_fetch_assoc($result);
    $stored_password = $row['Password'];

    $password_valid = password_verify($current_password, $stored_password)
        || hash_equals($stored_password, $current_password);

    if (!$password_valid) {
        echo "<script>alert('Current password is incorrect.'); window.location='myprofile.php';</script>";
        exit();
    }

    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $hashed_password = mysqli_real_escape_string($conn, $hashed_password);

    $update = "UPDATE Users
               SET Password = '$hashed_password'
               WHERE User_id = '$User_id'";

    if (mysqli_query($conn, $update)) {

        echo "<script>
                alert('Password changed successfully!');
                window.location='myprofile.php';
              </script>";
        exit();

    } else {
        echo "Error updating password: " . mysqli_error($conn);
    }

} else {
    header("Location: myprofile.php");
    exit();
}
?>