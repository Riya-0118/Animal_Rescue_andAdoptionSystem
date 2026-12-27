<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "conn.php";

$User_id = (int) $_SESSION['user_id'];
$User_Name = $_SESSION['name'] ?? 'User';
$email = $_SESSION['email'] ?? '';

$Initial = strtoupper(substr($User_Name, 0, 1));
$email = mysqli_real_escape_string($conn, $email);

$activePage = "profile";

$sql = "SELECT
            User_id, Email, Name, Phone, Password
            from Users
            WHERE User_id = $User_id";

$result = mysqli_query($conn, $sql);

$adoptionsql = "SELECT Adoption_id FROM Adoption_Request WHERE User_id = $User_id";
$aResult = mysqli_query($conn, $adoptionsql);

$sql_approved = "SELECT Adoption_id
                 FROM Adoption_Request
                 WHERE User_id = $User_id
                 AND Status = 'Approved'";

$rescuesql = "SELECT Rescue_id FROM Rescue_Request WHERE Email = '$email'";
$rResult = mysqli_query($conn, $rescuesql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .main {
            display: flex;
            align-items: center;
            gap: 22px;

            padding: 24px 28px;
            margin-bottom: 20px;

            background: linear-gradient(135deg, #2E7D32, #43a047);
            color: white;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(46,125,50,0.25);
        }

        .initial {
            width: 84px;
            height: 84px;
            flex-shrink: 0;

            background: white;
            color: #2E7D32;
            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 36px;
            font-weight: 600;
        }

        .profile-container h2 {
            font-size: 22px;
            font-weight: 600;
        }

        .profile-container p {
            margin-top: 4px;
            font-size: 14px;
            opacity: 0.9;
        }

        .profile-container .role {
            display: inline-block;
            margin-top: 12px;
            padding: 4px 12px;
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
            font-size: 12px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .card {
            padding: 2px 4px;
            text-align: center;
            background: white;
            border: 1px solid #e3ebe3;
            border-radius: 12px;
        }

        .card h4:first-child {
            font-size: 20px;
            line-height: 1.2;
            color: #2E7D32;
        }

        .card h4:last-child {
            font-size: 12px;
            line-height: 1.3;
            font-weight: 400;
            color: #6b7a6b;
        }

        .form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            align-items: start;
        }

        .update-profile,
        .Change-password {
            padding: 22px 24px;
            background: white;
            border: 1px solid #e3ebe3;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .update-profile h2,
        .Change-password h2 {
            font-size: 17px;
            font-weight: 600;
        }

        .update-profile > p,
        .Change-password > p {
            margin: 4px 0 18px;
            font-size: 13px;
            color: #6b7a6b;
        }

        .form label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 500;
        }

        .form input {
            width: 100%;
            padding: 11px 13px;
            margin-bottom: 16px;

            border: 1px solid #d5e0d5;
            border-radius: 9px;
            font-size: 14px;
        }

        .form input:focus {
            outline: none;
            border-color: #2E7D32;
            box-shadow: 0 0 0 3px rgba(46,125,50,0.15);
        }

        .form input[readonly] {
            background: #f3f6f3;
            color: #6b7a6b;
            cursor: not-allowed;
        }

        .form button {
            width: 100%;
            padding: 12px;

            background: #2E7D32;
            color: white;
            border: none;
            border-radius: 9px;

            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
        }

        .form button:hover {
            background: #1f5d25;
        }

        @media (max-width: 900px) {
            .form {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .main {
                flex-direction: column;
                text-align: center;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div id="content">

    <h1 class="page-title">My Profile</h1>

    <p class="welcome">
        View and update your profile information.
    </p>

    <div class="main">
        <?php
            echo "<div class='initial'>$Initial</div>";
        ?>

        <div class="profile-container">
        <?php
            if ($row) {
                echo "<h2>" . htmlspecialchars($row['Name']) . "</h2>";
                echo "<p>" . htmlspecialchars($row['Email']) . "</p>";
                echo "<p>" . htmlspecialchars($row['Phone']) . "</p>";
                echo "<span class='role'>Rescuer / Adopter</span>";
            } else {
                echo "<p>No profile information found.</p>";
            }
        ?>
        </div>
    </div>

    <div class="cards">
        <div class="card">
            <?php
                if (mysqli_num_rows($aResult) > 0) {
                    echo "<h4>" . mysqli_num_rows($aResult) . "</h4>";
                } else {
                    echo "<h4>0</h4>";
                }
            ?>
            <h4>Adoption Requests</h4>
        </div>

        <div class="card">
            <?php
                if (mysqli_num_rows($aResult) > 0) {
                    $approvedResult = mysqli_query($conn, $sql_approved);
                    echo "<h4>" . mysqli_num_rows($approvedResult) . "</h4>";
                } else {
                    echo "<h4>0</h4>";
                }
            ?>
            <h4>Approved Requests</h4>
        </div>

        <div class="card">
            <?php
                if (mysqli_num_rows($rResult) > 0) {
                    echo "<h4>" . mysqli_num_rows($rResult) . "</h4>";
                } else {
                    echo "<h4>0</h4>";
                }
            ?>
            <h4>Rescue Requests</h4>
        </div>
    </div>
        <div class="form">
            <div class="update-profile">
                <h2>Personal Details</h2>
                <p>Keep your contact details up to date.</p>

                <form action="update_profile.php" method="POST"
                    onsubmit="return validateProfile()">

                    <label for="name">Full Name:</label>
                    <input type="text" id="name" name="name"
                        value="<?php echo htmlspecialchars($row['Name']); ?>"
                        pattern="[A-Za-z ]{2,100}"
                        title="Enter at least 2 letters. Only letters and spaces are allowed."
                        required>

                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email"
                        value="<?php echo htmlspecialchars($row['Email']); ?>"
                        readonly>

                    <label for="phone">Phone:</label>
                    <input type="text" id="phone" name="phone"
                        value="<?php echo htmlspecialchars($row['Phone']); ?>"
                        pattern="[0-9]{10}"
                        maxlength="10"
                        minlength="10"
                        title="Phone number must contain exactly 10 digits."
                        required>

                    <button type="submit">Save Changes</button>
                </form>
            </div>

            <div class="Change-password">
                <h2>Change Password</h2>
                <p>Use at least 8 characters.</p>

                <form action="changepassword.php" method="POST"
                    onsubmit="return validatePassword()">

                    <label for="current_password">Current Password:</label>
                    <input type="password" id="current_password"
                        name="current_password" required>

                    <label for="new_password">New Password:</label>
                    <input type="password" id="new_password"
                        name="new_password" minlength="8" required>

                    <label for="confirm_password">Confirm New Password:</label>
                    <input type="password" id="confirm_password"
                        name="confirm_password" minlength="8" required>

                    <button type="submit">Update Password</button>
                </form>
            </div>

        </div>

    <script>
        function validateProfile() {

            let name = document.getElementById("name").value.trim();
            let phone = document.getElementById("phone").value.trim();

            let namePattern = /^[A-Za-z ]{2,100}$/;
            let phonePattern = /^[0-9]{10}$/;

            if (!namePattern.test(name)) {
                alert("Name must contain only letters and spaces.");
                return false;
            }

            if (!phonePattern.test(phone)) {
                alert("Phone number must contain exactly 10 digits.");
                return false;
            }

            return true;
        }


        function validatePassword() {

            let current = document.getElementById("current_password").value;
            let newPass = document.getElementById("new_password").value;
            let confirm = document.getElementById("confirm_password").value;

            if (newPass.length < 8) {
                alert("New password must contain at least 8 characters.");
                return false;
            }

            if (newPass !== confirm) {
                alert("New passwords do not match.");
                return false;
            }

            if (current === newPass) {
                alert("New password must be different from current password.");
                return false;
            }

            return true;
        }
    </script>

</body>
</html>