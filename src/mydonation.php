<?php

    session_start();

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    include "conn.php";

    $User_id = (int) $_SESSION['user_id'];
    $User_Name = $_SESSION['name'] ?? 'User';

    $activePage = "donation";

    $sql = "SELECT
                Donation_id,
                Amount,
                Method,
                Donation_date,
                Message,
                Status
            FROM Donation
            WHERE User_id = '$User_id'
            ORDER BY Donation_id DESC";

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

    <title>My Donations</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        .donation-amount {
            font-weight: 600;
            color: var(--green);
        }

        .donation-icon {
            color: var(--green);
            align-items: center;
            justify-content: center;
            margin-right: 8px;
        }

        .empty i {
            display: block;
            margin-bottom: 10px;
            font-size: 34px;
            color: var(--green);
        }

        .empty a {
            color: var(--green);
            font-weight: 600;
        }

        td{
            text-align: left;
        }

        .badge{
            padding: 4px 8px;
            background-color: var(--green-light);
            border-radius: 4px;
            color: var(--green);
            font-weight: 500;
        }
    </style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div id="content">

    <h1 class="page-title">My Donations</h1>

    <p class="welcome">
        View and track all your contributions to KumaCare.
    </p>

    <div class="panel">

        <?php if (mysqli_num_rows($result) > 0) { ?>

            <div class="table-wrap">

                <table>

                    <thead>
                        <tr>
                            <th>Donation ID</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Donation Date</th>
                            <th>Status</th>
                            <th>Message</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                        <tr>

                            <td>
                                <?php echo (int) $row['Donation_id']; ?>
                            </td>

                            <td>
                                <span class="donation-amount">
                                    Rs. <?php echo number_format((float) $row['Amount'], 2); ?>
                                </span>
                            </td>

                            <td>
                                <span class="donation-icon">
                                <?php
                                echo htmlspecialchars($row['Method'] ?? 'N/A');
                                ?> 
                                </span>
                            </td>

                            <td>
                                <?php
                                if (!empty($row['Donation_date'])) {
                                    echo htmlspecialchars(
                                        date("d M Y", strtotime($row['Donation_date']))
                                    );
                                } else {
                                    echo "N/A";
                                }
                                ?>
                            </td>

                            <td>
                                <?php
                                $statusClass = strtolower($row['Status'] ?? 'pending');
                                ?>

                                <span class="badge">
                                    <?php echo htmlspecialchars($row['Status'] ?? 'Pending'); ?>
                                </span>
                            </td>

                            <td>
                                <?php
                                echo !empty($row['Message'])
                                    ? htmlspecialchars($row['Message'])
                                    : '—';
                                ?>
                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            </div>

        <?php } else { ?>

            <div class="empty">

                <i class="fa-solid fa-hand-holding-heart"></i>

                You have not made any donations yet.

                <br>

                <a href="donation.php">
                    Make a donation
                </a>

            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>
