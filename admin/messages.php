<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include('../includes/config.php');

$result = mysqli_query($conn, "SELECT * FROM messages ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Messages Inbox</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="admin-body">

<div class="manage-wrapper">

    <h2>Inbox Messages</h2>

    <table class="project-table">

        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Actions</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <tr style="<?php echo $row['is_read'] ? '' : 'background:rgba(212,175,55,.05)'; ?>">

            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['subject']; ?></td>
            <td><?php echo substr($row['message'],0,50); ?>...</td>

            <td>

                <a href="view-message.php?id=<?php echo $row['id']; ?>" class="edit-btn">
                    View
                </a>

                <a href="delete-message.php?id=<?php echo $row['id']; ?>" class="delete-btn"
                   onclick="return confirm('Delete this message?')">
                    Delete
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>