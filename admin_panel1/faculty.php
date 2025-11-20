<?php
session_start();
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include 'db_config.php';

// Handle adding faculty
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_faculty"])) {
    $faculty_name = trim($_POST["faculty_name"]);

    if (!empty($faculty_name)) {
        $stmt = $conn->prepare("INSERT INTO faculties (faculty_name) VALUES (?)");
        $stmt->bind_param("s", $faculty_name);
        if ($stmt->execute()) {
            echo "<p>Faculty added successfully!</p>";
        } else {
            echo "<p>Error: " . $conn->error . "</p>";
        }
        $stmt->close();
    } else {
        echo "<p>Please enter a faculty name.</p>";
    }
}

// Handle faculty deletion
if (isset($_GET["delete_id"])) {
    $delete_id = $_GET["delete_id"];
    $stmt = $conn->prepare("DELETE FROM faculties WHERE faculty_id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        echo "<p>Faculty deleted successfully!</p>";
    } else {
        echo "<p>Error: " . $conn->error . "</p>";
    }
    $stmt->close();
}

// Fetch all faculties
$result = $conn->query("SELECT * FROM faculties");
?>

<!DOCTYPE html>
<html lang="en">


    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faculty Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">


<header class="header">
	<div class="item">
        <h2 class="logo"><i class='bx bxl-xing'></i>studyify</h2>
        </div>
	<nav class="navbarf" >
			
							<a href="index.php">
							</a>
							<a href="admin.php"><i class="glyphicon glyphicon-home"></i> Dashboard</a>
						    <a href="faculty.php"><i class="glyphicon glyphicon-calendar"></i> Create Faculty</a>
							<a href="student.php"><i class="glyphicon glyphicon-user"></i> Students List</a>
					        <a href="courses.php"><i class="glyphicon glyphicon-duplicate"></i> Create Course</a>
							<a href="index.php?page=logout"><i class="glyphicon glyphicon-off"></i> Logout</a>
                            
	</nav>
    </header>
    <h1>CREATE FACULTY</h1>

<body>

   


<style>
     body {
    background-image: url(imgs/adminbg.png);
    
}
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
    color:#eee;
    font-size: 25px;
    text-align: right;
    margin-right: 50px;
    margin-top: 0px;
}
.add{
    padding:230px 100px;
    width:900px;
    justify-content:center;
  
}
.list{
    padding:50px 200px;
    width:900px;
}
.faf{
    padding:00px 0px;
}
body {
    background-image: url(imgs/adminbg.png);
    text-align: center;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;

}
.table-container {
    margin-top: 20px;
}

.table {
    padding:400px 300px;
    width: 80%;
    border-collapse: collapse;
    margin-top: 500px;
    text-align: center;
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
}

th, td {
    padding: 12px;
    border: 1px solid #ddd;
}

th {
    background: #007BFF;
    color: white;
    font-weight: bold;
}

td {
    background: #f9f9f9;
}

.Action-btn {
    padding: 6px 12px;
    font-size: 14px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.3s ease-in-out;
    text-decoration: none;
}

.Action-btn.delete {
    background: #dc3545;
    color: white;
}

.Action-btn.delete:hover {
    background: #b02035;
    transform: scale(1.1);
}
.tab{
    padding-top:-100px;
    width:100%;
}

h2{
    color:white;
}

</style>
<br> <br> <br> <br> <br> <br>

    <!-- Form to add faculty -->
     
   <br> <br> <br> <br> <br> <br> <br><form method="post">
        <input type="text" name="faculty_name" placeholder="Enter Faculty Name" required>
        <button type="submit" name="add_faculty">Add Faculty</button>
    </form>
    <br> <h2>Faculty List</h2>
   <div class="tab">
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row["faculty_id"]; ?></td>
                <td><?php echo $row["faculty_name"]; ?></td>
                <td>
                    <a href="?delete_id=<?php echo $row["faculty_id"]; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
        </div>
    

    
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
