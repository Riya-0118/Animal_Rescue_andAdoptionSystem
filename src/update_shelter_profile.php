<?php
session_start();

if (!isset($_SESSION['shelter_id'])) {
    header("Location: login.php");
    exit();
}

include "conn.php";

$Shelter_id = (int) $_SESSION['shelter_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (strlen($name) < 2 || strlen($name) > 100) {
        echo "<script>alert('Shelter name must be 2 to 100 characters.'); window.location='shelter_profile.php';</script>";
        exit();
    }

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        echo "<script>alert('Phone number must contain exactly 10 digits.'); window.location='shelter_profile.php';</script>";
        exit();
    }

    if ($address === '' || strlen($address) > 255) {
        echo "<script>alert('Please enter a valid address.'); window.location='shelter_profile.php';</script>";
        exit();
    }

    $safe_name = mysqli_real_escape_string($conn, $name);
    $safe_phone = mysqli_real_escape_string($conn, $phone);
    $safe_address = mysqli_real_escape_string($conn, $address);

    $sql = "UPDATE Shelter
            SET Shelter_Name = '$safe_name',
                Phone = '$safe_phone',
                Address = '$safe_address'
            WHERE Shelter_id = $Shelter_id";

    if (mysqli_query($conn, $sql)) {

        $_SESSION['Shelter_name'] = $name;

        echo "<script>
                alert('Profile updated successfully!');
                window.location='profile.php';
              </script>";
        exit();

    } else {
        echo "Error updating profile. Please try again.";
    }

} else {
    header("Location: profile.php");
    exit();
}
?>