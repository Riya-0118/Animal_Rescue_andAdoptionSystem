<?php

    session_start();

    if (!isset($_SESSION['admin_id'])) {
        header("Location: login.php");
        exit();
    }

    include "conn.php";
    $Admin_id = (int) $_SESSION['admin_id'];
    $Admin_Name = $_SESSION['name'];

    $activePage = "rescueRequest";

    $sql = "SELECT * From Rescue_Request 
            ORDER BY Date DESC;";

    $result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rescue Requests</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        a{
            text-decoration: none; 
            background: #2E7D32;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
        }

    </style>
</head>
<body>

<?php include "admin_sidebar.php"; ?>

<div id="content">

    <h1 class="page-title">Rescue Requests</h1>

    <p class="welcome">
        Track the status of every animals to rescue.
    </p>

    <div class="panel">

        <?php if ($result && mysqli_num_rows($result) > 0) { ?>

            <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Rescue_id</th>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td>
                                <?php echo htmlspecialchars($row['Rescue_id']); ?>
                        </td>

                        <td><?php echo htmlspecialchars($row['Name']); ?></td>

                        <td><?php echo htmlspecialchars($row['Location']); ?> </td>

                        <td>
                            <?php echo htmlspecialchars(date("d M Y", strtotime($row['Date']))); ?>
                        </td>

                        <td>
                            <span class="badge <?php echo strtolower($row['Status']); ?>">
                                <?php echo htmlspecialchars($row['Status']); ?>
                            </span>
                        </td>

                        <td>
                            <a href="review_requests.php?Rescue_id=<?php echo $row['Rescue_id']; ?>">
                                Review
                            </a>
                        </td>
                    </tr>

                <?php } ?>
                </tbody>
            </table>
            </div>

        <?php } else { ?>

            <div class="empty">
                <i class="fa-solid fa-heart"></i>
                There is no rescue request here.<br>
            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>