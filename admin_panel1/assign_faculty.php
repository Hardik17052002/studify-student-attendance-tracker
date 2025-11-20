<?php
include 'db_config.php';

// Delete assignment if requested
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $del_stmt = $conn->prepare("DELETE FROM faculty_courses WHERE id = ?");
    $del_stmt->bind_param("i", $delete_id);
    $del_stmt->execute();
    $del_stmt->close();
    echo "<p style='color:red;'>Assignment deleted.</p>";
}

// Assign new course to faculty
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["assign_faculty"])) {
    $faculty_id = $_POST["faculty_id"];
    $course_id = $_POST["course_id"];

    // Check for duplicate
    $check_sql = "SELECT * FROM faculty_courses WHERE faculty_id = ? AND course_id = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $faculty_id, $course_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows === 0) {
        $stmt = $conn->prepare("INSERT INTO faculty_courses (faculty_id, course_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $faculty_id, $course_id);
        $stmt->execute();
        $stmt->close();
        echo "<p style='color:green;'>Course assigned successfully!</p>";
    } else {
        echo "<p style='color:orange;'>This course is already assigned to the selected faculty.</p>";
    }

    $check_stmt->close();
}

// Fetch data using correct table
$faculty_result = $conn->query("SELECT * FROM faculty"); // ✅ Correct table
$course_result = $conn->query("SELECT * FROM courses");

// Fetch current assignments
$assignments = $conn->query("
    SELECT fc.id, f.name AS faculty_name, c.course_name
    FROM faculty_courses fc
    JOIN faculty f ON fc.faculty_id = f.id
    JOIN courses c ON fc.course_id = c.course_id
    ORDER BY f.name
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assign Course to Faculty</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        table {
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, td, th {
            border: 1px solid black;
            padding: 10px;
        }
        select, input[type="submit"], button {
            padding: 10px;
            font-size: 16px;
        }
        .delete-btn {
            color: white;
            background-color: red;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<h2>Assign Course to Faculty</h2>

<form method="post">
    <label for="faculty_id">Select Faculty:</label>
    <select name="faculty_id" required>
        <option value="">-- Choose Faculty --</option>
        <?php while ($faculty = $faculty_result->fetch_assoc()): ?>
            <option value="<?= $faculty['id'] ?>"><?= htmlspecialchars($faculty['name']) ?></option>
        <?php endwhile; ?>
    </select><br><br>

    <label for="course_id">Select Course:</label>
    <select name="course_id" required>
        <option value="">-- Choose Course --</option>
        <?php while ($course = $course_result->fetch_assoc()): ?>
            <option value="<?= $course['course_id'] ?>"><?= htmlspecialchars($course['course_name']) ?></option>
        <?php endwhile; ?>
    </select><br><br>

    <button type="submit" name="assign_faculty">Assign Course</button>
</form>

<hr>

<h3>Currently Assigned Courses</h3>
<table>
    <tr>
        <th>Faculty</th>
        <th>Course</th>
        <th>Action</th>
    </tr>
    <?php while ($row = $assignments->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['faculty_name']) ?></td>
            <td><?= htmlspecialchars($row['course_name']) ?></td>
            <td>
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Remove this course from faculty?');">
                    <button class="delete-btn">Delete</button>
                </a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

</body>
</html>
