<?php
session_start();
include('../admin_panel1/db_config.php');

if (!isset($_SESSION['faculty_id'])) {
    header("Location: login.php");
    exit();
}

$faculty_id = $_SESSION['faculty_id'];

// Fetch courses assigned to faculty
$sql = "SELECT c.course_id, c.course_name 
        FROM faculty_courses fc
        JOIN courses c ON fc.course_id = c.course_id
        WHERE fc.faculty_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $faculty_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Welcome, Faculty</h2>
<h3>Your Assigned Courses</h3>

<?php while ($course = $result->fetch_assoc()) { ?>
    <div style="border: 1px solid #ccc; padding: 20px; margin: 10px 0;">
        <h4><?= $course['course_name'] ?></h4>
        <a href="add_student.php?course_id=<?= $course['course_id'] ?>">Add Students</a> |
        <a href="attendance.php?course_id=<?= $course['course_id'] ?>">Take Attendance</a>
    </div>
<?php } ?>
