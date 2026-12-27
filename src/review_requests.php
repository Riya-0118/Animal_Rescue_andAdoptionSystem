<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['Rescue_id'])) {
    header("Location: rescue_requests.php");
    exit();
}

$id = (int)$_GET['Rescue_id'];

if (isset($_POST['update'])) {
    $status = $_POST['status'];

    if (in_array($status, ['Pending', 'Approved', 'Rejected'])) {
        $sql = "UPDATE Rescue_Request
                SET Status = '$status'
                WHERE Rescue_id = $id";

        mysqli_query($conn, $sql);

        header("Location: admin.php?Rescue_id=$id");
        exit();
    }
}

$sql = "SELECT * FROM Rescue_Request WHERE Rescue_id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Request not found.";
    exit();
}

$row = mysqli_fetch_assoc($result);

$image_sql = "SELECT * FROM Rescue_Image WHERE Rescue_id = $id";
$image_result = mysqli_query($conn, $image_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Rescue Request</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f7f4;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 700px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #2e7d32;
            text-align: center;
        }

        .details {
            margin-top: 20px;
        }

        .details p {
            margin: 12px 0;
            line-height: 1.5;
        }

        .details strong {
            display: inline-block;
            width: 120px;
        }

        .images {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 15px 0;
        }

        .images img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 5px;
        }

        select, button {
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            font-size: 15px;
        }

        select {
            width: 100%;
            border: 1px solid #ccc;
        }

        button {
            background: #2e7d32;
            color: white;
            border: none;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background: #256428;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #2e7d32;
            text-decoration: none;
            padding: 10px;
        }

        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Review Rescue Request</h2>

    <div class="details">
        <p><strong>Request ID:</strong> <?php echo $row['Rescue_id']; ?></p>

        <p><strong>Name:</strong>
            <?php echo htmlspecialchars($row['Name']); ?>
        </p>

        <p><strong>Phone:</strong>
            <?php echo htmlspecialchars($row['Phone']); ?>
        </p>

        <p><strong>Email:</strong>
            <?php echo htmlspecialchars($row['Email']); ?>
        </p>

        <p><strong>Location:</strong>
            <?php echo htmlspecialchars($row['Location']); ?>
        </p>

        <p><strong>Description:</strong>
            <?php echo nl2br(htmlspecialchars($row['Description'])); ?>
        </p>

        <p><strong>Date:</strong>
            <?php echo htmlspecialchars($row['Date']); ?>
        </p>

        <p><strong>Current Status:</strong>
            <?php echo htmlspecialchars($row['Status']); ?>
        </p>
    </div>

    <h3>Uploaded Images</h3>

    <div class="images">
        <?php
        if (mysqli_num_rows($image_result) > 0) {
            while ($image = mysqli_fetch_assoc($image_result)) {
                $filename = htmlspecialchars($image['Image']);

                echo "<img src='photo/$filename' alt='Rescue image'>";
            }
        } else {
            echo "<p>No images uploaded.</p>";
        }
        ?>
    </div>

    <h3>Update Status</h3>

    <form method="POST">
        <select name="status" required>
            <option value="Pending"
                <?php if ($row['Status'] == 'Pending') echo 'selected'; ?>>
                Pending
            </option>

            <option value="Approved"
                <?php if ($row['Status'] == 'Approved') echo 'selected'; ?>>
                Approved
            </option>

            <option value="Rejected"
                <?php if ($row['Status'] == 'Rejected') echo 'selected'; ?>>
                Rejected
            </option>
        </select>
        <a href="admin.php" class="back">
        <button type="submit" name="update">Update Status</button></a>
        <a href="admin.php" class="back">   &larr; Back to Dashboard</a>
    
    </form>
</div>

</body>
</html>