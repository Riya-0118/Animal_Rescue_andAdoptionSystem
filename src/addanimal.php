<?php
session_start();
    if (!isset($_SESSION['shelter_id'])) {
        header("Location: login.php");
        exit();
    }
    include "conn.php";
    $activePage = "add";

    if (isset($_POST['submit'])) {
        $name= $_POST['name'];
        $Shelter_id = $_SESSION['shelter_id'];
        $Breed_id = $_POST['breed_id'];
        $Gender = $_POST['gender'];
        $DOB = $_POST['dob'];
        $Status = $_POST['status'];

        $image = $_FILES['image']['name'];
        $temp = $_FILES['image']['tmp_name'];

        $folder = "photo/";

        $extension = pathinfo($image, PATHINFO_EXTENSION);
        $newImage = uniqid("animal_") . "." . $extension;

        $destination = $folder . $newImage;

        if (move_uploaded_file($temp, $destination)) {

            $sql = "INSERT INTO Animal
                    (Name, Shelter_id, Breed_id, Image, Gender, DOB, Adoption_Status)
                    VALUES
                    ('$name','$Shelter_id', '$Breed_id', '$newImage', '$Gender', '$DOB', '$Status')";

            if (mysqli_query($conn, $sql)) {

                echo "<script>
                        alert('Animal added successfully');
                        window.location='shelterdashboard.php';
                    </script>";

            } else {
                echo "Error: " . mysqli_error($conn);
            }

        } else {
            echo "Image upload failed.";
        }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Animal</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap"
          rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
    #add {
        background-color: white;
        border: 1px solid #ddd;
        box-shadow: 0 4px 15px var(--green);
        border-radius: 10px;
        margin: 2% auto;
        width: 50%;
        padding: 25px;
    }

    label {
        display: inline-block;
        margin-bottom: 8px;
        color: #333;
        font-weight: bold;
    }

    input, select {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 15px;
        background-color: #fff;
    }

    input:focus, select:focus {
        outline: none;
        border-color: #2e7d32;
    }

    input[type="file"] {
        padding: 8px;
    }

    button {
        width: 100%;
        padding: 12px;
        background-color: #2e7d32;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
    }

    button:hover {
        background-color: #256428;
    }

    a {
        display: block;
        text-align: center;
        color: #2e7d32;
        text-decoration: none;
        margin-top: 10px;
    }

    a:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        div {
            width: 95%;
        }
    }
</style>
</head>

<body>
    <?php include 'shelter_sidebar.php'; ?>
    <div id="content">

    <h1 class="page-title">Add Animals</h1>

    <p class="welcome">
        Add new animals to the shelter.
    </p>

    <div id="add">
    
    <form method="POST" enctype="multipart/form-data">

        <label>Breed:</label><br>

        <select name="breed_id" required>

            <option value="">Select Breed</option>

            <?php

            $breed_sql = "SELECT * FROM Breed";
            $breed_result = mysqli_query($conn, $breed_sql);

            while ($breed = mysqli_fetch_assoc($breed_result)) {

            ?>

                <option value="<?php echo $breed['Breed_id']; ?>">
                    <?php echo $breed['Breed_Name']; ?>
                </option>

            <?php } ?>

        </select>

        <br><br>
        <label for="">Name</label><br>
        <input type="text" name="name" id="">
        <br><br>

        <label>Gender:</label><br>

        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>

        <br><br>

        <label>Date of Birth:</label><br>

        <input type="date" name="dob" required>

        <br><br>

        <label>Animal Image:</label><br>

        <input type="file"
            name="image"
            accept="image/png, image/jpeg, image/jpg"
            required>

        <br><br>

        <label>Adoption Status:</label><br>

        <select name="status">
            <option value="Available">Available</option>
            <option value="Adopted">Adopted</option>
        </select>

        <br><br>

        <button type="submit" name="submit">
            Add Animal
        </button>

    </form>

    </div>
</body>
</html>