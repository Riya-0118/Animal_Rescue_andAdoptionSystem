
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/conn.php';

if (!file_exists(__DIR__ . '/vendor/autoload.php')) {
    die("Composer autoload file not found.");
}

require_once __DIR__ . '/vendor/autoload.php';

function showAlert($message, $redirect = 'login.php')
{
    echo "<script>
        alert(" . json_encode($message) . ");
        window.location.href = " . json_encode($redirect) . ";
    </script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $cpassword = $_POST['cpassword'] ?? '';
    $role = $_POST['role'] ?? '';
    $terms = isset($_POST['terms']);

    if (
        $name === '' ||
        $email === '' ||
        $phone === '' ||
        $password === '' ||
        $cpassword === '' ||
        $role === ''
    ) {
        showAlert("Please fill in all fields.", "register.php");
    }

    if (!preg_match("/^[A-Za-z ]+$/", $name)) {
        showAlert("Name should contain only letters.", "register.php");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        showAlert("Please enter a valid email address.", "register.php");
    }

    if (!preg_match("/^[0-9]{10}$/", $phone)) {
        showAlert("Phone number must contain 10 digits.", "register.php");
    }

    if (strlen($password) < 8) {
        showAlert("Password must be at least 8 characters.", "register.php");
    }

    if ($password !== $cpassword) {
        showAlert("Passwords do not match.", "register.php");
    }

    if (!in_array($role, ['Adopter/Rescuer', 'Shelter'], true)) {
        showAlert("Please select a valid role.", "register.php");
    }

    if (!$terms) {
        showAlert("Please accept the Terms & Conditions.", "register.php");
    }

    if (!$conn || $conn->connect_error) {
        die("Database connection failed.");
    }

    $checkUser = $conn->prepare(
        "SELECT Email FROM Users WHERE Email = ?"
    );

    if (!$checkUser) {
        error_log($conn->error);
        die("Unable to check user registration.");
    }

    $checkUser->bind_param("s", $email);
    $checkUser->execute();
    $checkUser->store_result();

    $userExists = $checkUser->num_rows > 0;
    $checkUser->close();

    $checkShelter = $conn->prepare(
        "SELECT Email FROM Shelter WHERE Email = ?"
    );

    if (!$checkShelter) {
        error_log($conn->error);
        die("Unable to check shelter registration.");
    }

    $checkShelter->bind_param("s", $email);
    $checkShelter->execute();
    $checkShelter->store_result();

    $shelterExists = $checkShelter->num_rows > 0;
    $checkShelter->close();

    if ($userExists || $shelterExists) {
        showAlert("Email already exists.", "register.php");
    }

    $hashedPassword = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    if ($role === "Adopter/Rescuer") {

        $token = bin2hex(random_bytes(32));

        $sql = $conn->prepare(
            "INSERT INTO Users
            (Name, Email, Phone, Password,
             is_verified, verification_token)
            VALUES (?, ?, ?, ?, 0, ?)"
        );

        if (!$sql) {
            error_log($conn->error);
            die("Unable to prepare user registration.");
        }

        $sql->bind_param(
            "sssss",
            $name,
            $email,
            $phone,
            $hashedPassword,
            $token
        );

        if ($sql->execute()) {

            $sql->close();

            $mail = new PHPMailer(true);

            try {

                $smtpUsername = trim(
                    getenv('SMTP_USERNAME') ?: ''
                );

                $smtpPassword = trim(
                    getenv('SMTP_APP_PASSWORD') ?: ''
                );

                if (
                    $smtpUsername === '' ||
                    $smtpPassword === ''
                ) {
                    throw new Exception(
                        "SMTP credentials are missing."
                    );
                }

                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;

                $mail->Username = $smtpUsername;
                $mail->Password = $smtpPassword;

                $mail->SMTPSecure =
                    PHPMailer::ENCRYPTION_STARTTLS;

                $mail->Port = 587;

                $mail->setFrom(
                    $smtpUsername,
                    'KumaCare'
                );

                $mail->addAddress($email, $name);

                $baseUrl = getenv('APP_BASE_URL')
                    ?: 'http://localhost:8080';

                $verificationLink =
                    rtrim($baseUrl, '/') .
                    '/verify.php?token=' .
                    urlencode($token);

                $safeName = htmlspecialchars(
                    $name,
                    ENT_QUOTES,
                    'UTF-8'
                );

                $safeLink = htmlspecialchars(
                    $verificationLink,
                    ENT_QUOTES,
                    'UTF-8'
                );

                $mail->isHTML(true);

                $mail->Subject =
                    'Verify Your KumaCare Account';

                $mail->Body = "
                    <div style='font-family: Arial, sans-serif;
                                max-width: 600px;
                                margin: auto;
                                padding: 20px;
                                border: 1px solid #ddd;
                                border-radius: 10px;'>

                        <h2 style='color: #2E7D32;'>
                            Welcome to KumaCare!
                        </h2>

                        <p>Hello $safeName,</p>

                        <p>
                            Thank you for registering
                            with KumaCare.
                        </p>

                        <p>
                            Please verify your email
                            address by clicking the button below.
                        </p>

                        <p style='text-align: center;'>
                            <a href='$safeLink'
                               style='display: inline-block;
                                      padding: 12px 24px;
                                      background-color: #2E7D32;
                                      color: white;
                                      text-decoration: none;
                                      border-radius: 5px;'>
                                Verify Email
                            </a>
                        </p>

                        <p>
                            If you did not create this account,
                            you can ignore this email.
                        </p>

                        <p>
                            Regards,<br>
                            KumaCare Team
                        </p>

                    </div>
                ";

                $mail->AltBody =
                    "Welcome to KumaCare!\n\n" .
                    "Please verify your email using this link:\n" .
                    $verificationLink;

                $mail->send();

                showAlert(
                    "Registration successful! Please check your email to verify your account."
                );

            } catch (Throwable $e) {

                error_log(
                    "PHPMailer Error: " . $mail->ErrorInfo
                );

                error_log(
                    "SMTP Exception: " . $e->getMessage()
                );

                showAlert(
                    "Your account was created, but the verification email could not be sent. Please contact the administrator."
                );
            }

        } else {

            error_log(
                "User registration error: " . $sql->error
            );

            $sql->close();

            showAlert(
                "Registration failed. Please try again.",
                "register.php"
            );
        }
    }

    elseif ($role === "Shelter") {

        $sql = $conn->prepare(
            "INSERT INTO Shelter
            (Shelter_Name, Email, Phone, Password)
            VALUES (?, ?, ?, ?)"
        );

        if (!$sql) {
            error_log($conn->error);
            die("Unable to prepare shelter registration.");
        }

        $sql->bind_param(
            "ssss",
            $name,
            $email,
            $phone,
            $hashedPassword
        );

        if ($sql->execute()) {

            $sql->close();

            showAlert(
                "Shelter registration successful!"
            );

        } else {

            error_log(
                "Shelter registration error: " . $sql->error
            );

            $sql->close();

            showAlert(
                "Shelter registration failed. Please try again.",
                "register.php"
            );
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>KumaCare | Register</title>

    <link rel="stylesheet" href="Register.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"
          rel="stylesheet">

</head>

<body>

<div id="main">

    <div id="left">

        <img src="assets/dog.jpeg" alt="Dog">

    </div>

    <div id="right">

        <form method="post"
              name="registerForm"
              onsubmit="return validateForm();">

            <h1>Create an <b>Account</b></h1>

            <p>Join KumaCare and help animals.</p>

            <label for="name">Full Name</label><br>

            <input
                type="text"
                name="name"
                id="name"
                required
            ><br>

            <label for="email">Email Address</label><br>

            <input
                type="email"
                name="email"
                id="email"
                required
            ><br>

            <label for="phone">Phone Number</label><br>

            <input
                type="text"
                name="phone"
                id="phone"
                maxlength="10"
                required
            ><br>

            <label for="password">Password</label><br>

            <input
                type="password"
                name="password"
                id="password"
                required
            ><br>

            <label for="cpassword">Confirm Password</label><br>

            <input
                type="password"
                name="cpassword"
                id="cpassword"
                required
            ><br>

            <label for="role">I am a..</label><br>

            <select name="role" id="role" required>

                <option value="" selected disabled>
                    Choose a role
                </option>

                <option value="Adopter/Rescuer">
                    Adopter/Rescuer
                </option>

                <option value="Shelter">
                    Shelter
                </option>

            </select><br>

            <input
                type="checkbox"
                name="terms"
                id="term"
                required
            >

            <label for="term">
                I agree with the Terms & Conditions
            </label><br>

            <button type="submit" name="submit">
                Register
            </button>

            <p id="login">
                Already have an account?
                <a href="login.php">Login Here</a>
            </p>

        </form>

    </div>

</div>

<script>

function validateForm() {

    let form = document.forms["registerForm"];

    let name = form["name"].value.trim();
    let email = form["email"].value.trim();
    let phone = form["phone"].value.trim();
    let password = form["password"].value;
    let cpassword = form["cpassword"].value;
    let role = form["role"].value;
    let terms = form["terms"].checked;

    if (name === "") {
        alert("Please enter your full name.");
        return false;
    }

    if (!/^[A-Za-z ]+$/.test(name)) {
        alert("Name should contain only letters.");
        return false;
    }

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        alert("Please enter a valid email.");
        return false;
    }

    if (!/^[0-9]{10}$/.test(phone)) {
        alert("Phone number must contain 10 digits.");
        return false;
    }

    if (password.length < 8) {
        alert("Password must be at least 8 characters.");
        return false;
    }

    if (password !== cpassword) {
        alert("Passwords do not match.");
        return false;
    }

    if (role === "") {
        alert("Please choose a role.");
        return false;
    }

    if (!terms) {
        alert("Please accept the Terms & Conditions.");
        return false;
    }

    return true;
}

</script>

</body>
</html>
