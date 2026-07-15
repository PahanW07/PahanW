<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include('../includes/config.php');


// COUNTS

$projectCount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM projects")
)['total'];


$videoCount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM videos")
)['total'];


$messageCount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM messages")
)['total'];


$unreadCount = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM messages WHERE is_read=0")
)['total'];

?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<link rel="stylesheet" href="../assets/css/style.css">

<link rel="stylesheet" 
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>


<body class="admin-body">



<!-- TOP BAR -->

<div class="admin-topbar">


<div class="admin-title">

<h2>Dashboard</h2>

<p>
Welcome, <?php echo $_SESSION['admin']; ?>
</p>

</div>



<a href="logout.php" class="logout-btn">

Logout

</a>


</div>






<!-- STATS -->

<div class="stats-container">



<div class="stat-card">

<i class="fas fa-folder"></i>

<h3>
<?php echo $projectCount; ?>
</h3>

<p>
Projects
</p>

</div>





<div class="stat-card">

<i class="fas fa-video"></i>

<h3>
<?php echo $videoCount; ?>
</h3>

<p>
Videos
</p>

</div>






<div class="stat-card">

<i class="fas fa-envelope"></i>

<h3>
<?php echo $messageCount; ?>
</h3>

<p>
Total Messages
</p>

</div>






<div class="stat-card">

<i class="fas fa-bell"></i>

<h3>
<?php echo $unreadCount; ?>
</h3>

<p>
Unread Messages
</p>

</div>




</div>







<div class="analytics-box">


<h3>
Quick Analytics Overview
</h3>



<div class="analytics-grid">



<div class="analytics-card">

<h4>
Projects Growth
</h4>

<p>
Auto updated from database
</p>

</div>





<div class="analytics-card">

<h4>
Video Library
</h4>

<p>
<?php echo $videoCount; ?> videos uploaded
</p>

</div>






<div class="analytics-card">

<h4>
Message Activity
</h4>

<p>
Client inquiries tracking
</p>

</div>



</div>


</div>








<!-- QUICK ACTIONS -->


<div class="quick-actions">


<h3>
Quick Actions
</h3>




<div class="action-grid">



<a href="manage-projects.php" class="action-card">

<i class="fas fa-folder"></i>

Manage Projects

</a>





<a href="add-project.php" class="action-card">

<i class="fas fa-plus"></i>

Add Project

</a>







<a href="manage-videos.php" class="action-card">

<i class="fas fa-video"></i>

Manage Videos

</a>







<a href="add-video.php" class="action-card">

<i class="fas fa-film"></i>

Add Video

</a>







<a href="messages.php" class="action-card">

<i class="fas fa-inbox"></i>

Messages

</a>






<a href="#" class="action-card">

<i class="fas fa-cog"></i>

Settings

</a>





</div>



</div>




</body>

</html>