<?php
session_start();

if (!isset($_SESSION['shelter_id'])) {
    header("Location: login.php");
    exit();
}

include "conn.php";

$Shelter_id = (int) $_SESSION['shelter_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (
        empty($current_password) ||
        empty($new_password) ||
        empty($confirm_password)
    ) {
        echo "<script>alert('All password fields are required.'); window.location='profile.php';</script>";
        exit();
    }

    if (strlen($new_password) < 8) {
        echo "<script>alert('Password must contain at least 8 characters.'); window.location='profile.php';</script>";
        exit();
    }

    if ($new_password !== $confirm_password) {
        echo "<script>alert('New passwords do not match.'); window.location='profile.php';</script>";
        exit();
    }

    if ($current_password === $new_password) {
        echo "<script>alert('New password must be different from current password.'); window.location='profile.php';</script>";
        exit();
    }

    $sql = "SELECT Password FROM Shelter
            WHERE Shelter_id = $Shelter_id";

    $result = mysqli_query($conn, $sql);

    if (!$result || mysqli_num_rows($result) == 0) {
        echo "<script>alert('Shelter not found.'); window.location='profile.php';</script>";
        exit();
    }

    $row = mysqli_fetch_assoc($result);
    $stored_password = $row['Password'];

    if (password_get_info($stored_password)['algoName'] === 'unknown') {
        $password_valid = hash_equals($stored_password, $current_password);
    } else {
        $password_valid = password_verify($current_password, $stored_password);
    }

    if (!$password_valid) {
        echo "<script>alert('Current password is incorrect.'); window.location='profile.php';</script>";
        exit();
    }

    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $hashed_password = mysqli_real_escape_string($conn, $hashed_password);

    $update = "UPDATE Shelter
               SET Password = '$hashed_password'
               WHERE Shelter_id = $Shelter_id";

    if (mysqli_query($conn, $update)) {

        echo "<script>
                alert('Password changed successfully!');
                window.location='profile.php';
              </script>";
        exit();

    } else {
        echo "Error updating password. Please try again.";
    }

} else {
    header("Location: profile.php");
    exit();
}
?>