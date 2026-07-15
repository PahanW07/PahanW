<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include('../includes/config.php');


// DELETE VIDEO

if(isset($_GET['delete'])){


    $id = intval($_GET['delete']);


    // GET FILE NAMES

    $videoQuery = mysqli_query($conn,
    "SELECT * FROM videos WHERE id='$id'"
    );


    $video = mysqli_fetch_assoc($videoQuery);



    // DELETE VIDEO FILE

    if(file_exists("../assets/videos/".$video['video_file'])){

        unlink("../assets/videos/".$video['video_file']);

    }



    // DELETE THUMBNAIL

    if(!empty($video['thumbnail']) &&
       file_exists("../assets/uploads/".$video['thumbnail'])){

        unlink("../assets/uploads/".$video['thumbnail']);

    }



    // DELETE DATABASE RECORD

    mysqli_query($conn,
    "DELETE FROM videos WHERE id='$id'"
    );


    echo "

    <script>
    alert('Video Deleted Successfully');
    window.location='manage-videos.php';
    </script>

    ";


}




// GET ALL VIDEOS

$result = mysqli_query($conn,
"SELECT * FROM videos ORDER BY id DESC"
);


?>



<!DOCTYPE html>

<html>

<head>


<title>Manage Videos</title>


<link rel="stylesheet" href="../assets/css/style.css">


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


</head>



<body class="admin-body">





<div class="admin-top-actions">


<a href="dashboard.php" class="back-btn">

<i class="fas fa-arrow-left"></i>

Back Dashboard

</a>



<a href="add-video.php" class="submit-btn">

<i class="fas fa-plus"></i>

Add Video

</a>



</div>







<div class="manage-container">


<h1>
Manage Videos
</h1>





<div class="video-admin-grid">





<?php while($row=mysqli_fetch_assoc($result)){ ?>




<div class="video-admin-card">



<div class="video-preview">



<video 
controls
poster="../assets/uploads/<?php echo $row['thumbnail']; ?>">


<source 
src="../assets/videos/<?php echo $row['video_file']; ?>"
type="video/mp4">


</video>



</div>







<div class="video-details">


<h2>
<?php echo htmlspecialchars($row['title']); ?>
</h2>


<p>
Category:
<?php echo htmlspecialchars($row['category']); ?>
</p>



<p>

<?php echo htmlspecialchars($row['description']); ?>

</p>





<div class="video-actions">


<a href="edit-video.php?id=<?php echo $row['id']; ?>"
class="edit-btn">

<i class="fas fa-edit"></i>

Edit

</a>





<a href="manage-videos.php?delete=<?php echo $row['id']; ?>"
class="delete-btn"
onclick="return confirm('Delete this video?');">


<i class="fas fa-trash"></i>

Delete

</a>



</div>



</div>



</div>




<?php } ?>





</div>





</div>





</body>

</html>