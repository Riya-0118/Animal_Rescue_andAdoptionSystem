<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "conn.php";

$User_id = (int) $_SESSION['user_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (!preg_match("/^[a-zA-Z ]{2,100}$/", $name)) {
        echo "<script>alert('Name must contain only letters and spaces.'); window.location='profile.php';</script>";
        exit();
    }

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        echo "<script>alert('Phone number must contain exactly 10 digits.'); window.location='profile.php';</script>";
        exit();
    }

    $name = mysqli_real_escape_string($conn, $name);
    $phone = mysqli_real_escape_string($conn, $phone);

    $sql = "UPDATE Users
            SET Name = '$name',
                Phone = '$phone'
            WHERE User_id = '$User_id'";

    if (mysqli_query($conn, $sql)) {

        $_SESSION['name'] = $name;

        echo "<script>
                alert('Profile updated successfully!');
                window.location='myprofile.php';
              </script>";
        exit();

    } else {
        echo "Error updating profile: " . mysqli_error($conn);
    }

} else {
    header("Location: myprofile.php");
    exit();
}
?>