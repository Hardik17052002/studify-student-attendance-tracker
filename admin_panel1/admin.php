<?php
session_start();
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}
?>
<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db_config.php';

// Fetch admin details
$query = "SELECT * FROM admin WHERE admin_id = 1";
$result = mysqli_query($conn, $query);

if (!$result) {
    die("Database Query Failed: " . mysqli_error($conn));
}

$admin = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css"> <!-- Link your CSS file -->

<header class="header">
	<div class="item">
        <h2 class="logo"><i class='bx bxl-xing'></i>studyify</h2>
        </div>
        
        
</header>
<style>
    body {
    background-image: url(imgs/adminbg.png);
    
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
	.log a{
    position: relative;
    font-size: 20px;
    color:#000;
    margin-right: 30px;
    text-decoration: none;
    padding-top: 100px;
    margin-bottom: 20px;
}
.log a::after{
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
.log a:hover:after{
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
.navbar{
    background:transparent;
    height:210px;

}
.navbar h1{
    font-size:60px;
    padding-top:115px;
    color:white;
    padding:60px 350px;
    text-shadow: 0px 8px 20px rgba(0, 0, 0, 0.3);
}
.button-containers {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-top: 60px;
    width: 200px;
    max-width: 500px;
    padding:160px 750px;
}
.module-buttons {
    background:rgb(21, 76, 215);
    color: white;
    text-decoration: none;
    font-weight: bold;
    padding: 80px;
    border-radius: 15px;
    font-size: 25px; /* Increased text size */
    text-align: center;
    display: flex;
    justify-content: center;
    align-items: center;
    transition: all 0.3s ease-in-out;
    box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.3);
    height: 80px;
}

/* Hover Effect */
.module-buttons:hover {
    background:rgb(34, 141, 208);
    transform: scale(1.05);
}

.about-btns{
    display: flex;
    margin: 2rem 0;
    margin-top: -100px;
    margin-left: -300px;
}
.btn{
    font-size: 0.9rem;
    text-transform: uppercase;
    border: 2px solid #EA701A;
    border-radius: 7px;
    width: 130px;
    font-weight: 600;
    margin: 0 0.5rem;
    cursor: pointer;
    color:#fff;
    background: #EA701A;
    box-shadow: 0 0 5px #EA701A,
    0 0 25px #EA701A;
    
}

.btn.btn-pink:hover{
    border-color: #EA701A;
    color: #EA701A;
    box-shadow: 0 0 5px #EA701A,
    0 0 25px #EA701A,0 0 50px #EA701A,
    0 0 100px #EA701A,0 0 200px #EA701A;
}

.btn.btn-white:hover{
    background:#EA701A;
    border-color: #EA701A;
    color: #fff;
}
</style>
<body>



    <!-- Navigation Bar -->
    <div class="navbar">
        <h1>ADMIN DASHBOARD</h1>
        
        <a href="profile.php" class="profile-link">
            <img src="<?php echo !empty($admin['profile_picture']) ? $admin['profile_picture'] : 'uploads/default.png'; ?>" 
                class="profile-icon" 
                alt="Profile Picture">
        </a>
    </div>

    <!-- Button Modules -->
    <div class="button-containers">
    <a href="pending_faculty.php" class="module-buttons">Faculty Requests</a>
        <a href="student.php" class="module-buttons">View Students</a>
        <a href="courses.php" class="module-buttons">Create Courses</a>
        <a href="assign_faculty.php" class="module-buttons">Assign Faculty to Courses</a>
    </div>


<div class = "about-btns">
    <a href="../admin_panel1/logout.php">
        <button type = "button" class = "btn btn-white">Logout</button></a>
</div>

</body>
</html>
