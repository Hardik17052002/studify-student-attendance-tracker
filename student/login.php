<?php
session_start();
include('../admin_panel1/db_config.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $USN = $_POST['student_name'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM students WHERE student_name = '$USN'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $student = mysqli_fetch_assoc($result);

        if (password_verify($password, $student['password'])) {
            $_SESSION['student_id'] = $student['student_id'];
            $_SESSION['student_name'] = $student['student_name'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No such student found.";
    }
}
?>

<h2>Student Login</h2>
<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="post">
    USN: <input type="text" name="student_name" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <input type="submit" value="Login">
</form>
