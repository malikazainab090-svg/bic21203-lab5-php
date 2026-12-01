<?php
require_once "db.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = trim($_POST["matric"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = $_POST["role"] ?? "";

    if ($matric === "" || $name === "" || $password === "" || $role === "") {
        $message = "Please fill in all fields and select a role.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $matric, $name, $hashedPassword, $role);

        if ($stmt->execute()) {
            $message = "Registration successful! <a href='login.php'>Login here</a>.";
        } else {
            $message = "Could not register user: " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>
    <form method="POST" action="register.php">
        <label for="matric">Matric:</label>
        <input type="text" id="matric" name="matric" maxlength="10" required><br><br>

        <label for="name">Name:</label>
        <input type="text" id="name" name="name" maxlength="100" required><br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>

        <label for="role">Role:</label>
        <select id="role" name="role" required>
            <option value="">Please select</option>
            <option value="lecturer">lecturer</option>
            <option value="student">student</option>
        </select><br><br>

        <button type="submit">Submit</button>
    </form>

    <?php if ($message !== ""): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>
</body>
</html>