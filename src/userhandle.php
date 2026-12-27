<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include "conn.php";

$activePage = "users";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['delete_id'] ?? 0);

    $check = mysqli_query($conn, "SELECT
        (SELECT COUNT(*) FROM Adoption_Request WHERE User_id = $id) +
        (SELECT COUNT(*) FROM Rescue_Request r
         JOIN Users u ON u.Email = r.Email WHERE u.User_id = $id)");
    if (!$check) {
        die("Query failed: " . mysqli_error($conn));
    }

    if (mysqli_fetch_row($check)[0] > 0) {
        $message = "This user has adoption or rescue requests and cannot be deleted.";
    } else {
        try {
            $ok = mysqli_query($conn, "DELETE FROM Users WHERE User_id = $id");
        } catch (mysqli_sql_exception $e) {
            $ok = false;
        }
        $message = $ok ? "User deleted." : "Could not delete this user.";
    }

    $_SESSION['message'] = $message;
    header("Location: userhandle.php");
    exit();
}

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

$search = trim($_GET['search'] ?? '');
$like = "%" . $search . "%";

$stmt = mysqli_prepare($conn,
    "SELECT t.User_id, t.Name, t.Email, t.Phone,
            (SELECT COUNT(*) FROM Adoption_Request a WHERE a.User_id = t.User_id) AS Total
     FROM Users t
     WHERE t.Name LIKE ? OR t.Email LIKE ? OR t.Phone LIKE ?
     ORDER BY t.User_id DESC");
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
    <title>Manage Users</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="manage.css">
</head>
<body>

<?php include "admin_sidebar.php"; ?>

<div id="content">

    <h1 class="page-title">Manage Users</h1>
    <p class="welcome">View, search and remove registered users.</p>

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
                <th>Adoption Requests</th>
                <th>Action</th>
            </tr>

            <?php if (mysqli_num_rows($result) === 0): ?>
                <tr><td colspan="6">No users found.</td></tr>
            <?php endif; ?>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo (int) $row['User_id']; ?></td>
                    <td><?php echo e($row['Name']); ?></td>
                    <td><?php echo e($row['Email']); ?></td>
                    <td><?php echo e($row['Phone']); ?></td>
                    <td><?php echo (int) $row['Total']; ?></td>
                    <td>
                        <form method="POST"
                              onsubmit="return confirm('Delete this user?')">
                            <input type="hidden" name="delete_id" value="<?php echo (int) $row['User_id']; ?>">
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