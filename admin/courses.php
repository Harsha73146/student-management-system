<?php

include "../includes/config.php";

session_start();


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}


$query = "SELECT * FROM courses";

$result = mysqli_query($conn,$query);


?>


<!DOCTYPE html>

<html>

<head>

<title>Courses</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">
<link rel="stylesheet" href="../assets/css/students.css">

</head>


<body>
<?php include "../includes/sidebar.php"; ?>


<div class="main">


<header>

<h2>
Course Management
</h2>


<a href="add_course.php">
Add Course
</a>


</header>



<table>


<tr>

<th>ID</th>
<th>Course ID</th>
<th>Course Name</th>
<th>Duration</th>
<th>Description</th>
<th>Action</th>

</tr>



<?php while($row=mysqli_fetch_assoc($result)){ ?>


<tr>


<td>
<?php echo $row['id']; ?>
</td>


<td>
<?php echo $row['course_id']; ?>
</td>


<td>
<?php echo $row['course_name']; ?>
</td>


<td>
<?php echo $row['duration']; ?>
</td>


<td>
<?php echo $row['description']; ?>
</td>


<td>


<a href="edit_course.php?id=<?php echo $row['id']; ?>">
Edit
</a>


<a href="delete_course.php?id=<?php echo $row['id']; ?>">
Delete
</a>


</td>


</tr>


<?php } ?>


</table>


</div>


</body>

</html>