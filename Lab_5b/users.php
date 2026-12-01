<?php
session_start();
if (!isset($_SESSION["user_matric"])) {
    header("Location: login.php");
    exit();
}

require_once "db.php";

if (isset($_GET["delete"])) {
    $deleteMatric = $_GET["delete"];
    $delStmt = $conn->prepare("DELETE FROM users WHERE matric = ?");
    $delStmt->bind_param("s", $deleteMatric);
    $delStmt->execute();
    $delStmt->close();
    header("Location: users.php");
    exit();
}

$result = $conn->query("SELECT matric, name, role FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users</title>
</head>
<body>
    <p>
        <a href="register.php">Add User</a> |
        <a href="logout.php">Logout</a>
    </p>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Level</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row["matric"]); ?></td>
                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["role"]); ?></td>
                    <td>
                        <a href="update_user.php?matric=<?php echo urlencode($row["matric"]); ?>">Update</a>
                        <a href="users.php?delete=<?php echo urlencode($row["matric"]); ?>" onclick="return confirm('Delete this user?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>