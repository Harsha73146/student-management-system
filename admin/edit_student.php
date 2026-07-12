<?php

include "../includes/config.php";

session_start();


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}


$id = $_GET['id'];


// Get student data

$query = "SELECT * FROM students WHERE id=$id";

$result = mysqli_query($conn,$query);

$student = mysqli_fetch_assoc($result);



if(isset($_POST['update'])){


$student_id = $_POST['student_id'];
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$date = $_POST['date'];
$address = $_POST['address'];
$course = $_POST['course'];



$sql = "UPDATE students SET

student_id='$student_id',
fullname='$fullname',
email='$email',
phone='$phone',
gender='$gender',
date_of_birth='$date',
address='$address',
course='$course'

WHERE id=$id";



if(mysqli_query($conn,$sql)){


header("Location: students.php");

exit();

}


}


?>


<!DOCTYPE html>

<html>

<head>

<title>Edit Student</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>



<body>


<?php include "../includes/sidebar.php"; ?>


<div class="main">


<header>

<h2>
✏ Edit Student
</h2>

</header>




<div class="form-container">



<form method="POST">


<div class="form-grid">



<div class="form-group">

<label>
Student ID
</label>

<input 
type="text"
name="student_id"
value="<?php echo $student['student_id']; ?>">

</div>



<div class="form-group">

<label>
Full Name
</label>

<input 
type="text"
name="fullname"
value="<?php echo $student['fullname']; ?>">

</div>




<div class="form-group">

<label>
Email
</label>

<input 
type="email"
name="email"
value="<?php echo $student['email']; ?>">

</div>




<div class="form-group">

<label>
Phone
</label>

<input 
type="text"
name="phone"
value="<?php echo $student['phone']; ?>">

</div>




<div class="form-group">

<label>
Gender
</label>


<select name="gender">

<option>
<?php echo $student['gender']; ?>
</option>

<option>
Male
</option>

<option>
Female
</option>

</select>


</div>




<div class="form-group">

<label>
Date Of Birth
</label>


<input 
type="date"
name="date"
value="<?php echo $student['date_of_birth']; ?>">


</div>




<div class="form-group">

<label>
Course
</label>


<input 
type="text"
name="course"
value="<?php echo $student['course']; ?>">


</div>




<div class="form-group">


<label>
Address
</label>


<textarea name="address">

<?php echo $student['address']; ?>

</textarea>


</div>



</div>



<button class="form-btn" name="update">

Update Student

</button>



</form>


</div>



</div>



</body>

</html>