<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include('../includes/config.php');

$result = mysqli_query($conn, "SELECT * FROM projects ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Projects</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="admin-body">

<div class="manage-wrapper">

    <h2>Manage Projects</h2>

    <a href="add-project.php" class="btn-primary">+ Add New Project</a>

    <table class="project-table">

        <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <tr>

            <td>
                <img src="../assets/uploads/<?php echo $row['image']; ?>" width="80">
            </td>

            <td><?php echo $row['title']; ?></td>

            <td><?php echo $row['category']; ?></td>

            <td>

                <a href="edit-project.php?id=<?php echo $row['id']; ?>" class="edit-btn">
                    Edit
                </a>

                <a href="delete-project.php?id=<?php echo $row['id']; ?>" class="delete-btn"
                   onclick="return confirm('Delete this project?')">
                    Delete
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>