<?php
session_start();

include 'conn.php';

    if (!isset($_SESSION['shelter_id'])) {
        header("Location: login.php");
        exit();
    }

    $Shelter_id = $_SESSION['shelter_id'];
    $Shelter_Name = $_SESSION['name'];

    $activePage = "dashboard";

    $animal_sql = "SELECT * FROM Animal WHERE Shelter_id = '$Shelter_id'";
    $animal_result = mysqli_query($conn, $animal_sql);
    $animal_count = mysqli_num_rows($animal_result);

    $available_sql = "SELECT * FROM Animal 
                    WHERE Shelter_id = '$Shelter_id'
                    AND Adoption_Status = 'Available'";
    $available_result = mysqli_query($conn, $available_sql);
    $available_count = mysqli_num_rows($available_result);

    $request_sql = "SELECT Adoption_Request.*
                    FROM Adoption_Request
                    JOIN Animal
                    ON Adoption_Request.Animal_id = Animal.Animal_id
                    WHERE Animal.Shelter_id = '$Shelter_id'
                    AND Adoption_Request.Status = 'Pending'";

    $request_result = mysqli_query($conn, $request_sql);
    $request_count = mysqli_num_rows($request_result);

    $total_request_sql = "SELECT Adoption_Request.*
                        FROM Adoption_Request
                        JOIN Animal
                        ON Adoption_Request.Animal_id = Animal.Animal_id
                        WHERE Animal.Shelter_id = '$Shelter_id'";

    $total_request_result = mysqli_query($conn, $total_request_sql);
    $total_request_count = mysqli_num_rows($total_request_result);
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Shelter Dashboard - KumaCare</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"
    rel="stylesheet">
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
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
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .card, .action, .table-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px #ddd;
        }

        .card {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .card-icon {
            font-size: 25px;
            color: #2E7D32;
        }

        .card h2 {
            color: #2E7D32;
            font-size: 25px;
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
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .action h3 {
            color: #2E7D32;
            margin-bottom: 10px;
        }

        .action p {
            color: #777;
            margin-bottom: 15px;
        }

        .action a, .review {
            display: inline-block;
            background: #2E7D32;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
        }

        .action a:hover, .review:hover {
            background: #1f5d25;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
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
            background: #fff3cd;
            color: #856404;
            padding: 5px 10px;
            border-radius: 5px;
        }
    </style>

</head>

<body>
    <?php include "shelter_sidebar.php"; ?>
    <div class="main">

        <h1>
            Welcome, <?php echo htmlspecialchars($Shelter_Name); ?>!
        </h1>

        <p class="welcome">
            Manage your shelter animals and adoption requests.
        </p>

        <div class="cards">

            <div class="card">

                <div class="card-icon">
                    <i class="fa-solid fa-paw"></i>
                </div>

                <div>
                    <h2><?php echo $animal_count; ?></h2>
                    <p>Total Animals</p>
                </div>

            </div>


            <div class="card">

                <div class="card-icon">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div>
                    <h2><?php echo $available_count; ?></h2>
                    <p>Available for Adoption</p>
                </div>

            </div>


            <div class="card">

                <div class="card-icon">
                    <i class="fa-solid fa-clock"></i>
                </div>

                <div>
                    <h2><?php echo $request_count; ?></h2>
                    <p>Pending Requests</p>
                </div>

            </div>


            <div class="card">

                <div class="card-icon">
                    <i class="fa-solid fa-file-circle-check"></i>
                </div>

                <div>
                    <h2><?php echo $total_request_count; ?></h2>
                    <p>Total Requests</p>
                </div>

            </div>

        </div>

        <h2 class="section-title">Quick Actions</h2>

        <div class="actions">

            <div class="action">

                <h3>
                    <i class="fa-solid fa-plus"></i>
                    Add New Animal
                </h3>

                <p>
                    Add an animal to your shelter and make it available for adoption.
                </p>

                <a href="addanimal.php">
                    Add Animal
                </a>

            </div>


            <div class="action">

                <h3>
                    <i class="fa-solid fa-file-circle-check"></i>
                    Adoption Requests
                </h3>

                <p>
                    Review and manage adoption applications received for your animals.
                </p>

                <a href="adoption_requests.php">
                    Review Requests
                </a>

            </div>

        </div>

        <div class="table-container">

            <h2>Recent Adoption Requests</h2>

            <table>

                <tr>
                    <th>ID</th>
                    <th>User ID</th>
                    <th>Animal ID</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>

    <?php

    $recent_sql = "SELECT Adoption_Request.*
                FROM Adoption_Request
                JOIN Animal
                ON Adoption_Request.Animal_id = Animal.Animal_id
                WHERE Animal.Shelter_id = '$Shelter_id'
                ORDER BY Adoption_Request.Adoption_id DESC
                LIMIT 5";

    $recent_result = mysqli_query($conn, $recent_sql);

    if(mysqli_num_rows($recent_result) > 0){

        while($row = mysqli_fetch_assoc($recent_result)){

    ?>
                <tr>
                    <td>
                        <?php echo $row['Adoption_id']; ?>
                    </td>

                    <td>
                        <?php echo $row['User_id']; ?>
                    </td>

                    <td>
                        <?php echo $row['Animal_id']; ?>
                    </td>

                    <td>
                        <?php echo $row['Request_date']; ?>
                    </td>

                    <td>
                        <span class="status">
                            <?php echo $row['Status']; ?>
                        </span>
                    </td>

                </tr>

    <?php

        }

    }else{
    ?>
                <tr>
                    <td colspan="6">
                        No adoption requests found.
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