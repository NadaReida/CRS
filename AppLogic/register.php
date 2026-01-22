<?php
session_start();
include "db.php";

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION["student_id"];
$message = "";

/* Register course */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course = $_POST["course"];

    $sql = "INSERT INTO registrations (student_id, course_code)
            VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $student_id, $course);

    if ($stmt->execute()) {
        $message = "Course registered successfully.";
    } else {
        $message = "You are already registered in this course.";
    }
}


$courses = $conn->query("SELECT * FROM courses");

/* Load registered courses */
$registered = $conn->query(
    "SELECT course_code FROM registrations WHERE student_id='$student_id'"
);
?>

<!DOCTYPE html>
<html>
<head><title>Register Course</title></head>
<body>

<h2>Welcome <?php echo $_SESSION["student_name"]; ?></h2>

<form method="post">
    <select name="course" required>
        <?php while ($c = $courses->fetch_assoc()): ?>
            <option value="<?php echo $c['course_code']; ?>">
                <?php echo $c['course_code']; ?> - <?php echo $c['course_name']; ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit">Register</button>
</form>

<p><?php echo $message; ?></p>

<h3>Registered Courses</h3>
<ul>
<?php while ($r = $registered->fetch_assoc()): ?>
    <li><?php echo $r['course_code']; ?></li>
<?php endwhile; ?>
</ul>

<br>
<a href="logout.php">Logout</a>

</body>
</html>
