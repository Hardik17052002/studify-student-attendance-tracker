<?php
session_start();
include('../admin_panel1/db_config.php');

if (!isset($_SESSION['faculty_id'])) {
    header("Location: login.php");
    exit();
}

$faculty_id = $_SESSION['faculty_id'];

// Fetch courses assigned to this faculty
$course_sql = "SELECT c.course_id, c.course_name 
               FROM faculty_courses fc
               JOIN courses c ON fc.course_id = c.course_id
               WHERE fc.faculty_id = ?";
$course_stmt = $conn->prepare($course_sql);
$course_stmt->bind_param("i", $faculty_id);
$course_stmt->execute();
$course_result = $course_stmt->get_result();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_name = $_POST['student_name'];
    $reg_no = $_POST['reg_no'];
    $password = password_hash($reg_no, PASSWORD_DEFAULT);
    $course_id = $_POST['course_id'];

    // First check if student already exists
    $check_stmt = $conn->prepare("SELECT student_id FROM students WHERE reg_no = ?");
    $check_stmt->bind_param("s", $reg_no);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        // Student exists — get their ID
        $check_stmt->bind_result($student_id);
        $check_stmt->fetch();
    } else {
        // Insert new student
        $insert_stmt = $conn->prepare("INSERT INTO students (student_name, reg_no, password) VALUES (?, ?, ?)");
        $insert_stmt->bind_param("sss", $student_name, $reg_no, $password);
        $insert_stmt->execute();
        $student_id = $insert_stmt->insert_id;
        $insert_stmt->close();
    }
    $check_stmt->close();

    // Now link student to selected course
    $check_link = $conn->prepare("SELECT * FROM student_courses WHERE student_id = ? AND course_id = ?");
    $check_link->bind_param("ii", $student_id, $course_id);
    $check_link->execute();
    $check_link->store_result();

    if ($check_link->num_rows == 0) {
        $link_stmt = $conn->prepare("INSERT INTO student_courses (student_id, course_id) VALUES (?, ?)");
        $link_stmt->bind_param("ii", $student_id, $course_id);
        if ($link_stmt->execute()) {
            echo "<p style='color:green;'>Student added/linked successfully to course!</p>";
        } else {
            echo "<p style='color:red;'>Error linking student to course.</p>";
        }
        $link_stmt->close();
    } else {
        echo "<p style='color:orange;'>Student is already linked to this course.</p>";
    }
    $check_link->close();
}
?>

<h2>Add New Student</h2>
<form method="post">
    <input type="text" name="student_name" placeholder="Full Name" required><br><br>
    <input type="text" name="reg_no" placeholder="Reg No (also password)" required><br><br>

    <label>Select Course:</label>
    <select name="course_id" required>
        <option value="">--Choose--</option>
        <?php while ($course = $course_result->fetch_assoc()) { ?>
            <option value="<?= $course['course_id'] ?>"><?= $course['course_name'] ?></option>
        <?php } ?>
    </select><br><br>

    <input type="submit" value="Add Student">
</form>
