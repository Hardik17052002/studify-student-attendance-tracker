<?php
session_start();
include('../admin_panel1/db_config.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];

// Get all courses for this student
$courses_sql = "
    SELECT c.course_id, c.course_name
    FROM student_courses sc
    JOIN courses c ON sc.course_id = c.course_id
    WHERE sc.student_id = $student_id
";
$courses_result = mysqli_query($conn, $courses_sql);

$grand_total = 0;
$grand_present = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
        }

        table {
            border-collapse: collapse;
            width: 80%;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }

        h2, h3 {
            color: #333;
        }
    </style>
</head>
<body>

<h2>Welcome, <?php echo htmlspecialchars($student_name); ?></h2>
<h3>Your Attendance</h3>

<table>
    <tr>
        <th>Course</th>
        <th>Classes Attended</th>
        <th>Total Classes</th>
        <th>Percentage</th>
    </tr>

    <?php while ($course = mysqli_fetch_assoc($courses_result)) {
        $course_id = $course['course_id'];

        // Get attendance data for this course
        $att_sql = "
            SELECT 
                COUNT(*) AS total_classes,
                SUM(CASE WHEN is_present = 1 THEN 1 ELSE 0 END) AS presents
            FROM attendance
            WHERE student_id = $student_id AND course_id = $course_id
        ";

        $att_result = mysqli_query($conn, $att_sql);
        $att_data = mysqli_fetch_assoc($att_result);

        $total = $att_data['total_classes'];
        $present = $att_data['presents'] ?? 0;
        $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;

        $grand_total += $total;
        $grand_present += $present;
        ?>

        <tr>
            <td><?= htmlspecialchars($course['course_name']) ?></td>
            <td><?= $present ?></td>
            <td><?= $total ?></td>
            <td><?= $percentage ?>%</td>
        </tr>

    <?php } ?>

    <?php
    $overall_percent = $grand_total > 0 ? round(($grand_present / $grand_total) * 100, 2) : 0;
    ?>

    <tr style="font-weight: bold;">
        <td>Total</td>
        <td><?= $grand_present ?></td>
        <td><?= $grand_total ?></td>
        <td><?= $overall_percent ?>%</td>
    </tr>
</table>

</body>
</html>

