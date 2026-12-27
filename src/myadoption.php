<?php

    session_start();

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    include "conn.php";
    $User_id = (int) $_SESSION['user_id'];
    $User_Name = $_SESSION['name'];

    $activePage = "adoption";

    $sql = "SELECT AR.Adoption_id, AR.Request_date, AR.Status,
                   A.Animal_id, A.Name, A.Image, B.Breed_Name
            FROM Adoption_Request AR
            JOIN Animal A ON AR.Animal_id = A.Animal_id
            JOIN Breed B ON A.Breed_id = B.Breed_id
            WHERE AR.User_id = '$User_id'
            ORDER BY AR.Adoption_id DESC";

    $result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Adoption Requests</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        .animal-cell {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
        }

        .animal-cell img,
        .no-photo {
            width: 44px;
            height: 44px;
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
    </style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div id="content">

    <h1 class="page-title">My Adoption Requests</h1>

    <p class="welcome">
        Track the status of every animal you have asked to adopt.
    </p>

    <div class="panel">

        <?php if ($result && mysqli_num_rows($result) > 0) { ?>

            <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Animal</th>
                        <th>Breed</th>
                        <th>Request Date</th>
                        <th>Status</th>
                        <th>Details</th>
                    </tr>
                </thead>

                <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td>
                            <div class="animal-cell">

                                <?php if (!empty($row['Image'])) { ?>
                                    <img
                                        src="photo/<?php echo htmlspecialchars($row['Image']); ?>"
                                        alt="<?php echo htmlspecialchars($row['Name']); ?>">
                                <?php } else { ?>
                                    <div class="no-photo">
                                        <i class="fa-solid fa-paw"></i>
                                    </div>
                                <?php } ?>

                                <?php echo htmlspecialchars($row['Name']); ?>
                            </div>
                        </td>

                        <td><?php echo htmlspecialchars($row['Breed_Name']); ?></td>

                        <td>
                            <?php echo htmlspecialchars(date("d M Y", strtotime($row['Request_date']))); ?>
                        </td>

                        <td>
                            <span class="badge <?php echo strtolower($row['Status']); ?>">
                                <?php echo htmlspecialchars($row['Status']); ?>
                            </span>
                        </td>

                        <td>
                            <a href="animal_details.php?ID=<?php echo (int) $row['Animal_id']; ?>"
                               class="link-small">
                                View animal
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
                You have not submitted any adoption requests yet.<br>
                <a href="adoption.php">Find an animal to adopt</a>
            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>