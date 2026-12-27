<?php
session_start();
include 'conn.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();

    header("Location: index.php");
    exit();
}
$activePage = "dashboard";

$admin_name = $_SESSION['name'] ?? 'Admin';

$user_sql = "SELECT COUNT(*) AS total FROM Users";
$user_result = mysqli_query($conn, $user_sql);
$user_count = mysqli_fetch_assoc($user_result)['total'];

$shelter_sql = "SELECT COUNT(*) AS total FROM Shelter";
$shelter_result = mysqli_query($conn, $shelter_sql);
$shelter_count = mysqli_fetch_assoc($shelter_result)['total'];

$rescue_sql = "SELECT COUNT(*) AS total FROM Rescue_Request";
$rescue_result = mysqli_query($conn, $rescue_sql);
$rescue_count = mysqli_fetch_assoc($rescue_result)['total'];

$recent_sql = "SELECT * FROM Rescue_Request
               ORDER BY Rescue_id DESC LIMIT 5";

$recent_result = mysqli_query($conn, $recent_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - KumaCare</title>


    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet"> 
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', Arial, sans-serif;
        }

        body {
            background: #f5f7f5;
            color: #333;
        }

        button {
            width: 100%;
            padding: 10px;
            background: white;
            color: #2E7D32;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #e8f5e9;
        }

        .main {
            margin-left: 240px;
            padding: 30px;
        }

        .main h1 {
            color: #2E7D32;
            margin-bottom: 10px;
        }

        .welcome {
            color: #777;
            margin-bottom: 25px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px #ddd;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .card-icon {
            font-size: 28px;
            color: #2E7D32;
        }

        .card h2 {
            color: #2E7D32;
            font-size: 25px;
            margin-bottom: 5px;
        }

        .card p {
            color: #777;
            font-size: 13px;
        }

        .section-title {
            margin-bottom: 15px;
        }

        .actions {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .action,
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px #ddd;
        }

        .action h3 {
            color: #2E7D32;
            margin-bottom: 10px;
        }

        .action p {
            color: #777;
            margin-bottom: 15px;
        }

        .action a,
        .review {
            display: inline-block;
            background: #2E7D32;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .action a:hover,
        .review:hover {
            background: #1f5d25;
        }

        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            min-width: 650px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #2E7D32;
            color: white;
        }

        .status {
            display: inline-block;
            background: #fff3cd;
            color: #856404;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .status.approved {
            background: #d4edda;
            color: #155724;
        }

        .status.rejected {
            background: #f8d7da;
            color: #721c24;
        }

        .status.other {
            background: #e2e3e5;
            color: #383d41;
        }

        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 70px;
                padding: 20px 10px;
            }

            .sidebar h2 {
                font-size: 0;
            }

            .sidebar h2:after {
                content: "KC";
                font-size: 20px;
            }

            .sidebar a span {
                display: none;
            }

            .sidebar form button {
                font-size: 0;
            }

            .sidebar form button:after {
                content: "Logout";
                font-size: 12px;
            }

            .main {
                margin-left: 70px;
                padding: 20px;
            }

            .cards,
            .actions {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <?php include 'admin_sidebar.php'; ?>

    <div class="main">

        <h1>
            Welcome, <?php echo htmlspecialchars($admin_name); ?>!
        </h1>

        <p class="welcome">
            Manage users, shelters and rescue requests.
        </p>

        <div class="cards">

            <div class="card">
                <div class="card-icon">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <h2><?php echo $user_count; ?></h2>
                    <p>Total Users</p>
                </div>
            </div>

            <div class="card">
                <div class="card-icon">
                    <i class="fa-solid fa-house"></i>
                </div>
                <div>
                    <h2><?php echo $shelter_count; ?></h2>
                    <p>Total Shelters</p>
                </div>
            </div>

            <div class="card">
                <div class="card-icon">
                    <i class="fa-solid fa-file-circle-check"></i>
                </div>
                <div>
                    <h2><?php echo $rescue_count; ?></h2>
                    <p>Total Rescue Requests</p>
                </div>
            </div>

        </div>

        <h2 class="section-title">Quick Actions</h2>

        <div class="actions">

            <div class="action">
                <h3>
                    <i class="fa-solid fa-users"></i>
                    Manage Users
                </h3>

                <p>
                    View and manage registered users.
                </p>

                <a href="userhandle.php">
                    Manage Users
                </a>
            </div>

            <div class="action">
                <h3>
                    <i class="fa-solid fa-house"></i>
                    Manage Shelters
                </h3>

                <p>
                    View and manage registered shelters.
                </p>

                <a href="manage_shelter.php">
                    Manage Shelters
                </a>
            </div>

        </div>

        <div class="table-container">

            <h2>Recent Rescue Requests</h2>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php
                if ($recent_result && mysqli_num_rows($recent_result) > 0) {

                    while ($row = mysqli_fetch_assoc($recent_result)) {

                        $status = $row['Status'] ?? 'Pending';

                        $statusClass = 'other';

                        if ($status === 'Pending') {
                            $statusClass = '';
                        } elseif ($status === 'Approved') {
                            $statusClass = 'approved';
                        } elseif ($status === 'Rejected') {
                            $statusClass = 'rejected';
                        }
                ?>

                    <tr>
                        <td>
                            <?php echo htmlspecialchars($row['Rescue_id']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['Name'] ?? ''); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['Location'] ?? ''); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['Date'] ?? ''); ?>
                        </td>

                        <td>
                            <span class="status <?php echo $statusClass; ?>">
                                <?php echo htmlspecialchars($status); ?>
                            </span>
                        </td>

                        <td>
                        <a class="review" href="review_requests.php?Rescue_id=<?php echo (int) $row['Rescue_id']; ?>">
                            Review
                        </a>
                        </td>
                    </tr>

                <?php
                    }
                } else {
                ?>

                    <tr>
                        <td colspan="6">
                            No rescue requests found.
                        </td>
                    </tr>

                <?php
                }
                ?>
            </table>

        </div>

    </div>

</body>
</html>