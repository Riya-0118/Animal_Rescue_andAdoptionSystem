<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "conn.php";

$activePage = "shelters";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['delete_id'] ?? 0);

    $check = mysqli_query($conn, "SELECT COUNT(*) FROM Animal WHERE Shelter_id = $id");
    if (!$check) {
        die("Query failed: " . mysqli_error($conn));
    }

    if (mysqli_fetch_row($check)[0] > 0) {
        $message = "This shelter still has animals listed and cannot be deleted.";
    } else {
        try {
            $ok = mysqli_query($conn, "DELETE FROM Shelter WHERE Shelter_id = $id");
        } catch (mysqli_sql_exception $e) {
            $ok = false;
        }
        $message = $ok ? "Shelter deleted." : "Could not delete this shelter.";
    }

    $_SESSION['message'] = $message;
    header("Location: manage_shelter.php");
    exit();
}

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

$search = trim($_GET['search'] ?? '');
$like = "%" . $search . "%";

$stmt = mysqli_prepare($conn,
    "SELECT S.Shelter_id, S.Shelter_Name, S.Email, S.Phone, S.Address,
            (SELECT COUNT(*) FROM Animal a WHERE a.Shelter_id = S.Shelter_id) AS Total
     FROM Shelter S
     WHERE S.Shelter_Name LIKE ? OR S.Email LIKE ? OR S.Phone LIKE ?
     ORDER BY S.Shelter_id DESC");
mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

function e($value)
{
    return htmlspecialchars((string) $value);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Shelters</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="manage.css">
</head>
<body>

<?php include "admin_sidebar.php"; ?>

<div id="content">

    <h1 class="page-title">Manage Shelters</h1>
    <p class="welcome">View, search and remove registered shelters.</p>

    <?php if ($message): ?>
        <div class="notice"><?php echo e($message); ?></div>
    <?php endif; ?>

    <form class="search" method="GET">
        <input type="text" name="search" value="<?php echo e($search); ?>"
               placeholder="Search by name, email or phone">
        <button type="submit"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
    </form>

    <div class="table-box">
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Animals</th>
                <th>Action</th>
            </tr>

            <?php if (mysqli_num_rows($result) === 0): ?>
                <tr><td colspan="7">No shelters found.</td></tr>
            <?php endif; ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo (int) $row['Shelter_id']; ?></td>
                    <td><?php echo e($row['Shelter_Name']); ?></td>
                    <td><?php echo e($row['Email']); ?></td>
                    <td><?php echo e($row['Phone']); ?></td>
                    <td><?php echo e($row['Address']); ?></td>
                    <td><?php echo (int) $row['Total']; ?></td>
                    <td>
                        <form method="POST"
                              onsubmit="return confirm('Delete this shelter?')">
                            <input type="hidden" name="delete_id" value="<?php echo (int) $row['Shelter_id']; ?>">
                            <button type="submit" class="delete">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

</div>

</body>
</html>