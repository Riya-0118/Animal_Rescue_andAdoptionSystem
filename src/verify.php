<?php
include 'conn.php';

if (isset($_GET['token'])) {

    $token = mysqli_real_escape_string(
        $conn,
        $_GET['token']
    );

    $sql = "SELECT * FROM Users
            WHERE verification_token = '$token'
            AND is_verified = 0";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $update = "UPDATE Users
                   SET is_verified = 1,
                       verification_token = NULL
                   WHERE verification_token = '$token'";

        if (mysqli_query($conn, $update)) {
            echo "<script>
                    alert('Email verified successfully! You can now log in.');
                    window.location='login.php';
                  </script>";
        }

    } else {
        echo "Invalid or already verified link.";
    }

} else {
    echo "Verification token is missing.";
}
?>