<?php
include 'db_config.php';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];

    if ($_GET['action'] == 'approve') {
        $sql = "INSERT INTO faculty (name, email, subject, password)
                SELECT name, email, subject, password FROM faculty_requests WHERE id = $id";
        mysqli_query($conn, $sql);

        $delete = "DELETE FROM faculty_requests WHERE id = $id";
        mysqli_query($conn, $delete);
    }

    if ($_GET['action'] == 'reject') {
        $delete = "DELETE FROM faculty_requests WHERE id = $id";
        mysqli_query($conn, $delete);
    }
}

$result = mysqli_query($conn, "SELECT * FROM faculty_requests");
?>

<h2>Pending Faculty Registrations</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Subject</th>
        <th>Actions</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['name']; ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= $row['subject']; ?></td>
            <td>
                <a href="?action=approve&id=<?= $row['id']; ?>">Approve</a> |
                <a href="?action=reject&id=<?= $row['id']; ?>" style="color:red;">Reject</a>
            </td>
        </tr>
    <?php } ?>
</table>
