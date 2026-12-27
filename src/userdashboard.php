<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "conn.php";

$User_id = (int) $_SESSION['user_id'];
$User_Name = $_SESSION['name'] ?? 'User';

$activePage = "dashboard";

$sql_total = "SELECT COUNT(*) AS total
              FROM Adoption_Request
              WHERE User_id = $User_id";

$result_total = mysqli_query($conn, $sql_total);
$total_requests = mysqli_fetch_assoc($result_total)['total'];

$sql_pending = "SELECT COUNT(*) AS total
                FROM Adoption_Request
                WHERE User_id = $User_id
                AND Status = 'Pending'";

$result_pending = mysqli_query($conn, $sql_pending);
$pending_requests = mysqli_fetch_assoc($result_pending)['total'];

$sql_approved = "SELECT COUNT(*) AS total
                 FROM Adoption_Request
                 WHERE User_id = $User_id
                 AND Status = 'Approved'";

$result_approved = mysqli_query($conn, $sql_approved);
$approved_requests = mysqli_fetch_assoc($result_approved)['total'];

$recent_sql = "SELECT
                    ar.Adoption_id,
                    ar.Request_date,
                    ar.Status,
                    a.Name AS Animal_Name,
                    a.Image AS Animal_Image
               FROM Adoption_Request ar
               JOIN Animal a ON ar.Animal_id = a.Animal_id
               WHERE ar.User_id = $User_id
               ORDER BY ar.Adoption_id DESC
               LIMIT 5";

$recent_result = mysqli_query($conn, $recent_sql);

if (!$recent_result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Dashboard - KumaCare</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .section-title {
            margin-bottom: 14px;
            font-size: 17px;
            font-weight: 600;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            min-height: 75px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .card-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .card h2 {
            font-size: 23px;
            line-height: 1;
            margin: 0;
        }

        .card p {
            margin-top: 4px;
            font-size: 12px;
            color: var(--muted);
        }

        .blue {
            background: #e3f2fd;
            color: #1976d2;
        }

        .amber {
            background: #fff3cd;
            color: #d88a00;
        }

        .green {
            background: var(--green-light);
            color: var(--green);
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .action {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px 20px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            color: inherit;
            text-decoration: none;
            transition: 0.2s;
        }

        .action:hover {
            transform: translateY(-3px);
            border-color: #b9d9bb;
            box-shadow: 0 8px 20px rgba(46,125,50,0.15);
        }

        .action-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--green-light);
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .action h3 {
            font-size: 15px;
            font-weight: 600;
        }

        .action p {
            margin-top: 2px;
            font-size: 12px;
            color: var(--muted);
        }

        .recent {
            padding: 22px 24px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .recent-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }

        .recent-head h2 {
            font-size: 16px;
            font-weight: 600;
        }

        .view-all {
            font-size: 13px;
            font-weight: 500;
            color: var(--green);
            text-decoration: none;
        }

        .view-all:hover {
            text-decoration: underline;
        }

        .animal-cell {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }

        .animal-cell img,
        .no-photo {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .no-photo {
            background: var(--green-light);
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @media (max-width: 900px) {
            .quick-actions {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .recent {
                overflow-x: auto;
            }
        }
    </style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div id="content">

    <h1 class="page-title">
        Welcome back, <?php echo htmlspecialchars(ucwords($User_Name)); ?>!
    </h1>

    <p class="welcome">
        Find an animal, manage your adoption requests, and help make a difference.
    </p>

    <div class="cards">

        <div class="card">
            <div class="card-icon blue">
                <i class="fa-solid fa-heart"></i>
            </div>

            <div>
                <h2><?php echo $total_requests; ?></h2>
                <p>Total Requests</p>
            </div>
        </div>

        <div class="card">
            <div class="card-icon amber">
                <i class="fa-solid fa-clock"></i>
            </div>

            <div>
                <h2><?php echo $pending_requests; ?></h2>
                <p>Pending Requests</p>
            </div>
        </div>

        <div class="card">
            <div class="card-icon green">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <div>
                <h2><?php echo $approved_requests; ?></h2>
                <p>Approved Adoptions</p>
            </div>
        </div>

    </div>


    <h2 class="section-title">Quick Actions</h2>

    <div class="quick-actions">

        <a href="adoption.php" class="action">
            <div class="action-icon">
                <i class="fa-solid fa-paw"></i>
            </div>

            <div>
                <h3>Find an Animal</h3>
                <p>Browse animals waiting for a home</p>
            </div>
        </a>

        <a href="Rescue.php" class="action">
            <div class="action-icon">
                <i class="fa-solid fa-truck-medical"></i>
            </div>

            <div>
                <h3>Report a Rescue</h3>
                <p>Found an animal in need? Tell us</p>
            </div>
        </a>

        <a href="donation.php" class="action">
            <div class="action-icon">
                <i class="fa-solid fa-hand-holding-heart"></i>
            </div>

            <div>
                <h3>Donate</h3>
                <p>Help feed and treat shelter animals</p>
            </div>
        </a>

    </div>

    <div class="recent">

        <div class="recent-head">
            <h2>Recent Adoption Requests</h2>

            <a href="myadoption.php" class="view-all">
                View all &rarr;
            </a>
        </div>

        <div class="table-wrap">

            <?php if (mysqli_num_rows($recent_result) > 0) { ?>

                <table>

                    <thead>
                        <tr>
                            <th>Animal</th>
                            <th>Request ID</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php while ($row = mysqli_fetch_assoc($recent_result)) { ?>

                        <tr>

                            <td>
                                <div class="animal-cell">

                                    <?php if (!empty($row['Animal_Image'])) { ?>

                                        <img
                                            src="photo/<?php echo htmlspecialchars($row['Animal_Image']); ?>"
                                            alt="<?php echo htmlspecialchars($row['Animal_Name']); ?>">

                                    <?php } else { ?>

                                        <div class="no-photo">
                                            <i class="fa-solid fa-paw"></i>
                                        </div>

                                    <?php } ?>

                                    <?php echo htmlspecialchars($row['Animal_Name']); ?>

                                </div>
                            </td>

                            <td>
                                #<?php echo (int) $row['Adoption_id']; ?>
                            </td>

                            <td>
                                <?php
                                echo htmlspecialchars(
                                    date("d M Y", strtotime($row['Request_date']))
                                );
                                ?>
                            </td>

                            <td>
                                <span class="badge <?php echo htmlspecialchars(strtolower($row['Status'])); ?>">
                                    <?php echo htmlspecialchars($row['Status']); ?>
                                </span>
                            </td>

                        </tr>

                    <?php } ?>

                    </tbody>

                </table>

            <?php } else { ?>

                <div class="empty">
                    You have not submitted any adoption requests yet.
                    <br><br>

                    <a href="adoption.php">
                        Find an animal to adopt
                    </a>
                </div>

            <?php } ?>

        </div>

    </div>

</div>

</body>
</html>
