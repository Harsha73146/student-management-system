<?php

include "../includes/config.php";

session_start();


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}


$message="";


if(isset($_POST['submit'])){


$course_id = $_POST['course_id'];

$course_name = $_POST['course_name'];

$duration = $_POST['duration'];

$description = $_POST['description'];




$stmt = $conn->prepare(

"INSERT INTO courses

(course_id, course_name, duration, description)

VALUES

(?,?,?,?)"

);



$stmt->bind_param(

"ssss",

$course_id,
$course_name,
$duration,
$description

);



if($stmt->execute()){


$message="Course Added Successfully";


}

else{


$message="Error Adding Course";


}



}


?>


<!DOCTYPE html>

<html>

<head>

<title>Add Course</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>


<body>


<?php include "../includes/sidebar.php"; ?>


<div class="main">


<header>

<h2>
➕ Add New Course
</h2>

</header>



<div class="form-container">


<?php if($message!=""){ ?>

<p class="message">

<?php echo htmlspecialchars($message); ?>

</p>

<?php } ?>



<form method="POST">


<div class="form-grid">



<div class="form-group">

<label>
Course ID
</label>


<input
type="text"
name="course_id"
placeholder="Enter Course ID"
required>


</div>




<div class="form-group">

<label>
Course Name
</label>


<input
type="text"
name="course_name"
placeholder="Enter Course Name"
required>


</div>




<div class="form-group">

<label>
Duration
</label>


<input
type="text"
name="duration"
placeholder="Example: 6 Months">


</div>



</div>



<div class="form-group">

<label>
Description
</label>


<textarea
name="description"
placeholder="Enter Course Description">
</textarea>


</div>




<button class="form-btn" name="submit">

Add Course

</button>



</form>


</div>


</div>


</body>

</html>