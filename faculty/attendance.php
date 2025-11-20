<?php
session_start();
include('../admin_panel1/db_config.php');

if (!isset($_SESSION['faculty_id'])) {
    header("Location: login.php");
    exit();
}

$faculty_id = $_SESSION['faculty_id'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['course_id'])) {
    $course_id = $_POST['course_id'];
    $date = date('Y-m-d'); // current date

    foreach ($_POST['attendance'] as $student_id => $status) {
        $is_present = ($status == 'present') ? 1 : 0;

        // Insert into attendance table
        $stmt = $conn->prepare("INSERT INTO attendance (student_id, course_id, faculty_id, date, is_present) 
                                VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iiisi", $student_id, $course_id, $faculty_id, $date, $is_present);
        $stmt->execute();
    }

    echo "<p style='color:green;'>Attendance saved for today.</p>";
}

// Get courses assigned to this faculty
$courses_result = mysqli_query($conn,
    "SELECT c.course_id, c.course_name 
     FROM faculty_courses fc
     JOIN courses c ON fc.course_id = c.course_id
     WHERE fc.faculty_id = $faculty_id"
);

// If a course is selected, fetch students
$students = [];
if (isset($_POST['course_id'])) {
    $course_id = $_POST['course_id'];
    $students_result = mysqli_query($conn,
        "SELECT s.student_id, s.student_name 
         FROM student_courses sc
         JOIN students s ON sc.student_id = s.student_id
         WHERE sc.course_id = $course_id"
    );

    while ($row = mysqli_fetch_assoc($students_result)) {
        $students[] = $row;
    }
}
?>

<h2>Take Attendance</h2>

<form method="post">
    <label>Select Course:</label>
    <select name="course_id" onchange="this.form.submit()" required>
        <option value="">--Select Course--</option>
        <?php while ($course = mysqli_fetch_assoc($courses_result)) { ?>
            <option value="<?= $course['course_id'] ?>" 
                <?php if (isset($course_id) && $course_id == $course['course_id']) echo 'selected'; ?>>
                <?= $course['course_name'] ?>
            </option>
        <?php } ?>
    </select>
</form>

<?php if (!empty($students)) { ?>
    <form method="post">
        <input type="hidden" name="course_id" value="<?= $course_id ?>">
        <table border="1" cellpadding="8">
            <tr><th>Student Name</th><th>Status</th></tr>
            <?php foreach ($students as $stu) { ?>
                <tr>
                    <td><?= $stu['student_name'] ?></td>
                    <td>
                        <label>
                            <input type="radio" name="attendance[<?= $stu['student_id'] ?>]" value="present" required> Present
                        </label>
                        <label>
                            <input type="radio" name="attendance[<?= $stu['student_id'] ?>]" value="absent"> Absent
                        </label>
                    </td>
                </tr>
            <?php } ?>
        </table>
        <br><input type="submit" value="Submit Attendance">
    </form>
<?php } ?>
