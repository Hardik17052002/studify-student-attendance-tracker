<?php
session_start();
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}
include 'db_config.php';

// Fetch all students
$students = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="css/style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
</head>
<body>
    <div class="fade-in">
        <h1>Admin Dashboard</h1>
    </div>

    <h1>Student List</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Attendance Percentage</th>
        </tr>

        <?php while ($student = $students->fetch_assoc()):
            $student_id = $student['student_id'];
            
            // Fetch all attendance data for this student across all their courses
            $att_sql = "
                SELECT 
                    COUNT(*) AS total_classes,
                    SUM(CASE WHEN is_present = 1 THEN 1 ELSE 0 END) AS presents
                FROM attendance
                WHERE student_id = $student_id
            ";
            $att_result = $conn->query($att_sql);
            $att_data = $att_result->fetch_assoc();

            $total = $att_data['total_classes'];
            $present = $att_data['presents'] ?? 0;
            $percentage = $total > 0 ? round(($present / $total) * 100, 2) : 0;
        ?>

            <tr>
                <td><?= $student["student_id"] ?></td>
                <td><?= htmlspecialchars($student["student_name"]) ?></td>
                <td><?= $percentage ?>%</td>
            </tr>

        <?php endwhile; ?>
    </table>

    <br><a href="admin.php">Back to Dashboard</a>

    <script>
        window.onload = function() {
            const fadeInElements = document.querySelectorAll('.fade-in');
            fadeInElements.forEach(el => el.classList.add('show'));
        };
    </script>
</body>
</html>
