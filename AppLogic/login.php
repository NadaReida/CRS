<?php
session_start();
include "db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["student_id"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM students WHERE student_id=? AND password=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $id, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $_SESSION["student_id"] = $row["student_id"];
        $_SESSION["student_name"] = $row["name"];
        header("Location: register.php");
        exit();
    } else {
        $error = "Invalid ID or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
<h2>Student Login</h2>

<form method="post">
    Student ID: <input type="text" name="student_id" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Login</button>
</form>

<p style="color:red;"><?php echo $error; ?></p>
</body>
</html>
