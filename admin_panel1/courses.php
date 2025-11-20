<?php
session_start();
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include 'db_config.php';

// Handle adding a course
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_course"])) {
    $course_name = trim($_POST["course_name"]);

    if (!empty($course_name)) {
        $stmt = $conn->prepare("INSERT INTO courses (course_name) VALUES (?)");
        $stmt->bind_param("s", $course_name);
        if ($stmt->execute()) {
            echo "<p>Course added successfully!</p>";
        } else {
            echo "<p>Error: " . $conn->error . "</p>";
        }
        $stmt->close();
    } else {
        echo "<p>Please enter a course name.</p>";
    }
}

// Handle deleting a course
if (isset($_GET["delete_id"])) {
    $delete_id = $_GET["delete_id"];
    $stmt = $conn->prepare("DELETE FROM courses WHERE course_id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        echo "<p>Course deleted successfully!</p>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }
    $stmt->close();
}

// Fetch all courses
$result = $conn->query("SELECT * FROM courses");
?>

<!DOCTYPE html>
<html lang="en">

<link rel="stylesheet" href="css/style.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">

<header class="header">
	<div class="item">
        <h2 class="logo"><i class='bx bxl-xing'></i>Studify</h2>
        </div>
	<nav class="navbarf" >
							<a href="admin.php"><i class="glyphicon glyphicon-home"></i> Dashboard</a>
						    <a href="faculty.php"><i class="glyphicon glyphicon-calendar"></i> Create Faculty</a>
							<a href="student.php"><i class="glyphicon glyphicon-user"></i> Students List</a>
					        <a href="courses.php"><i class="glyphicon glyphicon-duplicate"></i> Create Course</a>
							<a href="index.php?page=logout"><i class="glyphicon glyphicon-off"></i> Logout</a>
			
	</nav>
</header>
<h1>Create Courses</h1>
<body>
<style>
    h1{
    background:transparent;
    padding:00px 100px;
    justify-content: space-between;
    align-items: center;
    width: 100%;
    position: absolute;
    top: 0;
    left: 0;
    font-size:60px;
    padding-top:115px;
    color:white;
    text-shadow: 0px 8px 20px rgba(0, 0, 0, 0.3);

}
    .header{
    position:absolute;
    top: 0;
    left: 0;
    width: 100%;
    padding: 40px 5%;
    background:transparent;
    display: flex;
    align-items:center;
    z-index: 100;

}
	.navbarf a{
    position: relative;
    font-size: 20px;
    color:#000;
    margin-right: 30px;
    text-decoration: none;
    padding-top: 100px;
    margin-bottom: 20px;
}
.navbarf a::after{
    content: "";
    position: absolute;
    left: 0;
    width: 100%;
    height: 2px;
    background: #000;
    bottom: -7px;
    border-radius: 5px;
    transform: translateY(10px);
    opacity: 0;
    transition: .5s ease;
}
.navbarf a:hover:after{
    transform: translateY(0);
    opacity: 1;
}
	.item .logo{
    color:#000;
    font-size: 25px;
    text-align: right;
    margin-right: 50px;
    margin-top: 0px;
}

.post{
    padding:330px 100px;
    width:900px;
    justify-content:center;
}

  
</style>
<br> <br> <br> <br> <br> <br> <br>
    

    <!-- Form to add course -->
    <br> <br> <br> <br> <br> <br> <br>
    <form method="post">
        <input type="text" name="course_name" placeholder="Enter Course Name" required>
        <button type="submit" name="add_course">Add Course</button>
    </form>

   <br> <h2>Course List</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Course Name</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row["course_id"]; ?></td>
                <td><?php echo $row["course_name"]; ?></td>
                <td>
                    <a href="?delete_id=<?php echo $row["course_id"]; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
    <script>
    window.onload = function() {
        document.getElementById("loadingScreen").style.display = "none";
    };
</script>
<script>
    // Select all elements with class "fade-in"
    const fadeInElements = document.querySelectorAll('.fade-in');

    // Create an observer to watch when elements come into view
    const fadeInObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');  // Add the "show" class when element is visible
            }
        });
    }, { threshold: 0.1 });  // Activate when 10% of the element is visible

    // Apply observer to all fade-in elements
    fadeInElements.forEach(el => fadeInObserver.observe(el));
</script>

</body>
</html>
