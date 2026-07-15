<?php
session_start();
include('../includes/config.php');

$id = $_GET['id'];

mysqli_query($conn, "UPDATE messages SET is_read=1 WHERE id=$id");

$result = mysqli_query($conn, "SELECT * FROM messages WHERE id=$id");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Message</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="admin-body">

<div class="project-form-wrapper">

    <div class="form-card">

        <h2><?php echo $data['subject']; ?></h2>

        <p><strong>Name:</strong> <?php echo $data['name']; ?></p>
        <p><strong>Email:</strong> <?php echo $data['email']; ?></p>

        <hr>

        <p style="margin-top:20px;">
            <?php echo $data['message']; ?>
        </p>

        <br>

        <a href="messages.php" class="back-btn">
            Back to Inbox
        </a>

    </div>

</div>

</body>
</html>