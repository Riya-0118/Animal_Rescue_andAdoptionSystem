<?php
    session_start();

    include 'conn.php';
    if (!isset($_SESSION['shelter_id'])) {
        header("Location: login.php");
        exit();
    }
        
    $Shelter_id = $_SESSION['shelter_id'];
    $Shelter_Name = $_SESSION['name'];
        
    $activePage = "animals";
        
    $sql = "SELECT Animal_id, Name, Breed_Name, Image, Gender, DOB, Adoption_Status FROM Animal A 
    Join Breed B on A.Breed_id = B.Breed_id 
    WHERE Shelter_id = '$Shelter_id'";
    $result = mysqli_query($conn,$sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Animals</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .status{
            border-radius:80px;
            background-color: var(--green-light);
            padding: 5px 8px;
        }
        th{
            background-color: var(--green-light);
        }
        .view{
            border-radius:80px;
            background-color: var(--green-light);
            padding: 5px 8px;
            color: var(--green-dark);
        }
        a{

            text-decoration: none;
        }
        
    </style>
</head>
<body>

    <?php include 'shelter_sidebar.php'; ?>
    <div id="content">

        <h1 class="page-title">My Animals</h1>

        <p class="welcome">
            Track the status of every animal you have.
        </p>

    <div class="panel">
    
    <table class="table-wrap">
        <tr>
            <th>Animal_id</th>
            <th>Name</th>
            <th>Breed Name</th>
            <th>Gender</th>
            <th>DOB</th>
            <th>Status</th>
            <th>Details</th>
        </tr>
        <?php
            if(mysqli_num_rows($result) > 0){

                while($row = mysqli_fetch_assoc($result)){

                ?>
                <tr>
                    <td>
                        <?php echo $row['Animal_id']; ?>
                    </td>

                    <td>
                        <?php echo $row['Name']; ?>
                    </td>

                    <td>
                        <?php echo $row['Breed_Name']; ?>
                    </td>

                    <td>
                        <?php echo $row['Gender']; ?>
                    </td>

                    <td>
                        <?php echo $row['DOB']; ?>
                    </td>

                    <td>
                        <span class="status">
                            <?php echo $row['Adoption_Status']; ?>
                        </span>
                    </td>
                    <td>
                    <a href="view_animal.php?Animal_id=<?php echo $row['Animal_id']; ?>">
                        <span class="view">
                        <i class="fa-solid fa-eye"></i>View Details
                        </span>
                    </a>
                    </td>
                </tr>
            <?php
                }
            }
        ?>
    </table>
</body>
</html>
            
