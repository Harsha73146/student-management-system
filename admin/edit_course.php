<?php

include "../includes/config.php";

session_start();


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}



if(!isset($_GET['id'])){

    header("Location: courses.php");
    exit();

}



$id = $_GET['id'];



// Get course data securely

$stmt = $conn->prepare(

"SELECT * FROM courses WHERE id=?"

);


$stmt->bind_param(

"i",

$id

);


$stmt->execute();


$result = $stmt->get_result();


$course = $result->fetch_assoc();



if(!$course){

    echo "Course not found";
    exit();

}




// Update course securely

if(isset($_POST['update'])){


$course_id = $_POST['course_id'];

$course_name = $_POST['course_name'];

$duration = $_POST['duration'];

$description = $_POST['description'];




$update = $conn->prepare(

"UPDATE courses SET

course_id=?,
course_name=?,
duration=?,
description=?

WHERE id=?"

);



$update->bind_param(

"ssssi",

$course_id,
$course_name,
$duration,
$description,
$id

);



if($update->execute()){


header("Location: courses.php");

exit();


}



}



?>


<!DOCTYPE html>

<html>

<head>

<title>Edit Course</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>


<body>


<?php include "../includes/sidebar.php"; ?>


<div class="main">


<header>

<h2>
✏ Edit Course
</h2>

</header>



<div class="form-container">


<form method="POST">


<div class="form-grid">



<div class="form-group">

<label>
Course ID
</label>


<input
type="text"
name="course_id"
value="<?php echo htmlspecialchars($course['course_id']); ?>"
required>


</div>




<div class="form-group">

<label>
Course Name
</label>


<input
type="text"
name="course_name"
value="<?php echo htmlspecialchars($course['course_name']); ?>"
required>


</div>




<div class="form-group">

<label>
Duration
</label>


<input
type="text"
name="duration"
value="<?php echo htmlspecialchars($course['duration']); ?>">


</div>




</div>




<div class="form-group">

<label>
Description
</label>


<textarea
name="description">

<?php echo htmlspecialchars($course['description']); ?>

</textarea>


</div>




<button class="form-btn" name="update">

Update Course

</button>



</form>


</div>


</div>


</body>

</html>