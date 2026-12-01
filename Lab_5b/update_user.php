<?php
session_start();
if (!isset($_SESSION["user_matric"])) {
    header("Location: login.php");
    exit();
}

require_once "db.php";

$matricParam = $_GET["matric"] ?? ($_POST["matric"] ?? "");
if ($matricParam === "") {
    header("Location: users.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $newName = trim($_POST["name"] ?? "");
    $newRole = trim($_POST["role"] ?? "");

    $updStmt = $conn->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
    $updStmt->bind_param("sss", $newName, $newRole, $matricParam);
    $updStmt->execute();
    $updStmt->close();

    header("Location: users.php");
    exit();
}

$stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $matricParam);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    header("Location: users.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
</head>
<body>
    <h1>Update User</h1>

    <form method="POST" action="update_user.php">
        <label for="matric">Matric</label>
        <input type="text" id="matric" name="matric" value="<?php echo htmlspecialchars($user["matric"]); ?>" readonly><br>

        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user["name"]); ?>" required><br>

        <label for="role">Access Level</label>
        <input type="text" id="role" name="role" value="<?php echo htmlspecialchars($user["role"]); ?>" required><br>

        <button type="submit">Update</button>
        <a href="users.php">Cancel</a>
    </form>
</body>
</html>