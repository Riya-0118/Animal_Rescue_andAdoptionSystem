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

$activePage = "rescue";

$email = mysqli_real_escape_string($conn, $email);

$sql = "SELECT
            R.Rescue_id,
            R.Date,
            R.Status
        FROM Rescue_Request R
        WHERE R.Email = '$email'
        ORDER BY R.Date DESC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Rescue Requests</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<?php include "sidebar.php"; ?>

<div id="content">

    <h1 class="page-title">My Rescue Requests</h1>

    <p class="welcome">
        Track the status of animals you have applied to Rescue.
    </p>

    <div class="panel">

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>Rescue ID</th>
                        <th>Status</th>
                        <th>Request Date</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (mysqli_num_rows($result) > 0) { ?>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                        <tr>
                            <td>
                                <?php echo htmlspecialchars($row['Rescue_id']); ?>
                            </td>

                            <td>
                                <?php
                                $statusClass = strtolower($row['Status']);
                                ?>

                                <span class="badge <?php echo htmlspecialchars($statusClass); ?>">
                                    <?php echo htmlspecialchars($row['Status']); ?>
                                </span>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    date("d M Y", strtotime($row['Date']))
                                );
                                ?>
                            </td>
                        </tr>

                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="3" class="empty">
                            <i class="fa-solid fa-heart"></i>
                            <p>You have not submitted any rescue requests yet.</p>
                            <br>
                            <a href="Rescue.php" class="link-small">
                                Send a rescue request.
                            </a>
                        </td>
                    </tr>

                <?php } ?>

                </tbody>
            </table>

        </div>

    </div>

</div>

</body>
</html>
