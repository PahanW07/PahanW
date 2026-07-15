<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include('../includes/config.php');


if(!isset($_GET['id'])){
    die("Project ID not found");
}


$id = intval($_GET['id']);


// GET PROJECT

$query = mysqli_query($conn,"SELECT * FROM projects WHERE id='$id'");


if(mysqli_num_rows($query)==0){
    die("Project not found");
}


$row = mysqli_fetch_assoc($query);




// UPDATE PROJECT

if(isset($_POST['update'])){


    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);

    $client = mysqli_real_escape_string($conn,$_POST['client']);
    $year = mysqli_real_escape_string($conn,$_POST['year']);

    $tools = mysqli_real_escape_string($conn,$_POST['tools']);

    $video_link = mysqli_real_escape_string($conn,$_POST['video_link']);



    mysqli_query($conn,

    "UPDATE projects SET

    title='$title',
    category='$category',
    description='$description',
    client='$client',
    project_year='$year',
    tools='$tools',
    video_link='$video_link'


    WHERE id='$id'"

    );






    // UPDATE COVER IMAGE

    if(!empty($_FILES['image']['name'])){


        $image = $_FILES['image']['name'];

        $tmp = $_FILES['image']['tmp_name'];


        move_uploaded_file(
            $tmp,
            "../assets/uploads/".$image
        );



        mysqli_query($conn,

        "UPDATE projects SET image='$image'
        WHERE id='$id'"

        );


    }







    // ADD NEW GALLERY IMAGES


    if(isset($_FILES['gallery'])){


        foreach($_FILES['gallery']['name'] as $key=>$img){



            if($img!=""){



                $tmp = $_FILES['gallery']['tmp_name'][$key];



                move_uploaded_file(

                    $tmp,

                    "../assets/uploads/".$img

                );



                mysqli_query($conn,


                "INSERT INTO project_gallery

                (project_id,image)

                VALUES

                ('$id','$img')"


                );


            }


        }


    }





    echo "

    <script>

    alert('Project Updated Successfully');

    window.location='manage-projects.php';

    </script>

    ";

}



?>



<!DOCTYPE html>

<html>

<head>

<title>Edit Project</title>

<link rel="stylesheet" href="../assets/css/style.css?v=2">

</head>


<body>



<div class="edit-container">



<div class="edit-header">


<a href="manage-projects.php" class="back-btn">
← Back
</a>


<h1>Edit Project</h1>


</div>





<div class="edit-card">





<!-- IMAGE PREVIEW -->


<div class="preview-side">


<img

src="../assets/uploads/<?php echo $row['image']; ?>"

class="preview-image">


<h3>
<?php echo $row['title']; ?>
</h3>



</div>









<!-- FORM -->


<div class="form-side">


<form method="POST" enctype="multipart/form-data">






<div class="input-group">

<label>Project Title</label>


<input

type="text"

name="title"

value="<?php echo htmlspecialchars($row['title']); ?>"

required>


</div>







<div class="input-group">

<label>Category</label>


<select name="category">



<option value="design"

<?php if($row['category']=="design") echo "selected"; ?>>

Design

</option>



<option value="branding"

<?php if($row['category']=="branding") echo "selected"; ?>>

Branding

</option>



<option value="video"

<?php if($row['category']=="video") echo "selected"; ?>>

Video

</option>



<option value="photography"

<?php if($row['category']=="photography") echo "selected"; ?>>

Photography

</option>


</select>


</div>







<div class="input-group">

<label>Overview</label>


<textarea

name="description"

rows="5">

<?php echo htmlspecialchars($row['description']); ?>

</textarea>


</div>








<div class="input-group">

<label>Client</label>


<input

type="text"

name="client"

value="<?php echo htmlspecialchars($row['client']); ?>">


</div>








<div class="input-group">

<label>Project Year</label>


<input

type="number"

name="year"

value="<?php echo $row['project_year']; ?>">


</div>








<div class="input-group">

<label>Tools Used</label>


<input

type="text"

name="tools"

value="<?php echo htmlspecialchars($row['tools']); ?>">


</div>









<div class="input-group">

<label>YouTube Video Link</label>


<input

type="url"

name="video_link"

value="<?php echo htmlspecialchars($row['video_link']); ?>"

placeholder="https://youtube.com/...">


</div>









<div class="input-group">

<label>Change Cover Image</label>


<input

type="file"

name="image">


</div>









<div class="input-group">

<label>Add Gallery Images</label>


<input

type="file"

name="gallery[]"

multiple>


</div>









<button

type="submit"

name="update"

class="update-btn">


Update Project


</button>





</form>



</div>





</div>





<!-- EXISTING GALLERY -->


<div class="existing-gallery">


<h2>Existing Gallery</h2>


<div class="gallery-grid">



<?php


$gallery = mysqli_query($conn,

"SELECT * FROM project_gallery WHERE project_id='$id'"

);



while($img=mysqli_fetch_assoc($gallery)){


?>


<img

src="../assets/uploads/<?php echo $img['image']; ?>">



<?php } ?>



</div>


</div>




</div>



</body>

</html>