<?php

session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include('../includes/config.php');



if(isset($_POST['save'])){


    $title = mysqli_real_escape_string($conn,$_POST['title']);

    $category = mysqli_real_escape_string($conn,$_POST['category']);

    $description = mysqli_real_escape_string($conn,$_POST['description']);



    $uploadDir = "../assets/videos/";

    $thumbDir = "../assets/uploads/";



    // CREATE FOLDERS IF NOT EXIST

    if(!is_dir($uploadDir)){
        mkdir($uploadDir,0777,true);
    }


    if(!is_dir($thumbDir)){
        mkdir($thumbDir,0777,true);
    }




    // VIDEO UPLOAD


    $video = $_FILES['video']['name'];

    $videoTmp = $_FILES['video']['tmp_name'];


    move_uploaded_file(
        $videoTmp,
        $uploadDir.$video
    );





    // THUMBNAIL UPLOAD


    $thumbnail = $_FILES['thumbnail']['name'];

    $thumbTmp = $_FILES['thumbnail']['tmp_name'];


    if($thumbnail!=""){

        move_uploaded_file(
            $thumbTmp,
            $thumbDir.$thumbnail
        );

    }




    // INSERT DATABASE


    $query = "

    INSERT INTO videos

    (
    title,
    category,
    description,
    video_file,
    thumbnail
    )


    VALUES


    (
    '$title',
    '$category',
    '$description',
    '$video',
    '$thumbnail'
    )

    ";



    if(mysqli_query($conn,$query)){


        echo "

        <script>

        alert('Video Added Successfully');

        window.location='manage-videos.php';

        </script>

        ";


    }
    else{

        echo mysqli_error($conn);

    }



}



?>



<!DOCTYPE html>

<html>

<head>

<title>Add Video</title>


<link rel="stylesheet" href="../assets/css/style.css">


</head>



<body class="admin-body">





<div class="project-form-wrapper">


<div class="form-card">



<h2>
<i class="fas fa-video"></i>
Add Video Trailer
</h2>



<p>
Upload your creative video work
</p>





<form method="POST" enctype="multipart/form-data">





<div class="input-group">

<label>
Video Title
</label>


<input 
type="text"
name="title"
placeholder="Enter video title"
required>

</div>






<div class="input-group">

<label>
Category
</label>


<select name="category">


<option value="Film">
Film
</option>


<option value="Commercial">
Commercial
</option>


<option value="Event">
Event
</option>


<option value="Documentary">
Documentary
</option>


<option value="Other">
Other
</option>


</select>


</div>







<div class="input-group">


<label>
Description
</label>


<textarea
name="description"
rows="5"
placeholder="About this video">
</textarea>


</div>








<div class="input-group">


<label>
Upload Video (.mp4)
</label>


<input 
type="file"
name="video"
accept="video/mp4"
required>


</div>







<div class="input-group">


<label>
Video Thumbnail
</label>


<input 
type="file"
name="thumbnail"
accept="image/*">


</div>







<button 
type="submit"
name="save"
class="submit-btn">


<i class="fas fa-save"></i>

Save Video


</button>



</form>





</div>


</div>






</body>


</html>