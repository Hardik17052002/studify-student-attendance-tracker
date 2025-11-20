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
?>
<?php
include 'db_config.php';

// Fetch admin details
$result = $conn->query("SELECT * FROM admin WHERE admin_id = 1");
$admin = $result->fetch_assoc();

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $new_password = trim($_POST["new_password"]);
    $profile_picture = $admin["profile_picture"];

    // Handle file upload
    if (!empty($_FILES["profile_picture"]["name"])) {
        $target_dir = "uploads/";
        $new_file_name = $target_dir . basename($_FILES["profile_picture"]["name"]);

        if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $new_file_name)) {
            // Delete old profile picture if it's not the default one
            if ($admin['profile_picture'] != 'uploads/default.png' && file_exists($admin['profile_picture'])) {
                unlink($admin['profile_picture']);
            }
            $profile_picture = $new_file_name;
        }
    }

    // Update query
    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE admin SET username=?, password=?, profile_picture=? WHERE admin_id=1");
        $stmt->bind_param("sss", $username, $hashed_password, $profile_picture);
    } else {
        $stmt = $conn->prepare("UPDATE admin SET username=?, profile_picture=? WHERE admin_id=1");
        $stmt->bind_param("ss", $username, $profile_picture);
    }

    if ($stmt->execute()) {
        echo "<p class='success-message'>Profile updated successfully!</p>";
        header("Refresh:1");
    } else {
        echo "<p class='error-message'>Error updating profile: " . $conn->error . "</p>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Profile</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="profile-container">
    <h1>Admin Profile</h1>
    
    <img src="<?php echo $admin['profile_picture']; ?>" class="profile-pic" alt="Profile Picture">

    <form method="post" enctype="multipart/form-data" class="profile-form">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($admin['username']); ?>" required>

        <label for="new_password">New Password (Optional):</label>
        <input type="password" id="new_password" name="new_password" placeholder="Enter New Password">

        <label for="profile_picture">Profile Picture:</label>
        <input type="file" id="profile_picture" name="profile_picture">

        <button type="submit">Update Profile</button>
    </form>

    <a href="admin.php" class="back-link">Back to Dashboard</a>
</div>

</body>
</html>
