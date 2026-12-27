<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['shelter_id'])) {
    header("Location: login.php");
    exit();
}

$id = (int)($_GET['Animal_id'] ?? 0);
$shelter_id = (int)$_SESSION['shelter_id'];
$activePage = "animals";

$sql = "SELECT A.*, B.Breed_Name FROM Animal A
        JOIN Breed B ON A.Breed_id = B.Breed_id
        WHERE A.Animal_id = $id AND A.Shelter_id = $shelter_id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animal Details</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .animal-img { 
            width: 300px; 
            max-width: 100%; 
            border-radius: 8px; 
        }
        a{
            text-decoration: none;
            color: var(--green-dark);
        }
    </style>
</head>
<body>

<?php include 'shelter_sidebar.php'; ?>

<div id="content">
    <h1 class="page-title">Animal Details</h1>

    <div class="panel">
        <?php if ($row) { ?>
            <img class="animal-img" src="photo/<?php echo htmlspecialchars((string)$row['Image'], ENT_QUOTES); ?>" alt="Animal">

            <p><b>Name:</b> <?php echo htmlspecialchars((string)$row['Name']); ?></p>
            <p><b>Breed:</b> <?php echo htmlspecialchars((string)$row['Breed_Name']); ?></p>
            <p><b>Gender:</b> <?php echo htmlspecialchars((string)$row['Gender']); ?></p>
            <p><b>DOB:</b> <?php echo htmlspecialchars((string)$row['DOB']); ?></p>
            <p><b>Status:</b> <?php echo htmlspecialchars((string)$row['Adoption_Status']); ?></p>
        <?php } else { ?>
            <p>Animal not found.</p>
        <?php } ?>
        <a href="shelter_animals.php">&larr; Back to My Animals</a>
    </div>
</div>

</body>
</html>