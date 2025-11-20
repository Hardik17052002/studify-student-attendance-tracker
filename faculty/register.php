<?php
include '../admin_panel1/db_config.php'; // Adjust path if needed

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO faculty_requests (name, email, subject, password) 
            VALUES ('$name', '$email', '$subject', '$password')";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:green;'>Registration request sent. Await admin approval.</p>";
    } else {
        echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

<h2>Faculty Registration</h2>
<form method="post" style="width:300px;">
    <input type="text" name="name" placeholder="Full Name" required><br><br>
    <input type="email" name="email" placeholder="Email Address" required><br><br>
    <input type="text" name="subject" placeholder="Subject Taught" required><br><br>
    <input type="password" name="password" placeholder="Create Password" required><br><br>
    <input type="submit" value="Register">
</form>
