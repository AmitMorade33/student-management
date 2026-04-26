<?php include 'db.php';
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $conn->query("INSERT INTO students (name, email, course) VALUES ('$name','$email','$course')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<body>
<h2>Add Student</h2>
<form method="POST">
<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="course" placeholder="Course" required>
<button name="submit">Add</button>
</form>
</body>
</html>