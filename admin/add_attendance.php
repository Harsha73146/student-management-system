<?php

include "../includes/config.php";

session_start();


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}


$message="";


// Get students securely

$students = mysqli_query(
    $conn,
    "SELECT student_id, fullname FROM students"
);



if(isset($_POST['submit'])){


$student_id = $_POST['student_id'];

$date = $_POST['date'];

$status = $_POST['status'];




$stmt = $conn->prepare(

"INSERT INTO attendance

(student_id,date,status)

VALUES

(?,?,?)"

);



$stmt->bind_param(

"sss",

$student_id,
$date,
$status

);



if($stmt->execute()){


$message="Attendance Added Successfully";


}

else{


$message="Error Adding Attendance";


}



}


?>


<!DOCTYPE html>

<html>

<head>

<title>Mark Attendance</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>


<body>


<?php include "../includes/sidebar.php"; ?>


<div class="main">


<header>

<h2>
📝 Mark Attendance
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
Student
</label>


<select name="student_id" required>


<option value="">
Select Student
</option>


<?php while($row=mysqli_fetch_assoc($students)){ ?>


<option value="<?php echo $row['student_id']; ?>">

<?php echo $row['student_id']." - ".$row['fullname']; ?>

</option>


<?php } ?>


</select>


</div>




<div class="form-group">

<label>
Date
</label>


<input 
type="date"
name="date"
required>


</div>




<div class="form-group">

<label>
Status
</label>


<select name="status">


<option value="Present">
Present
</option>


<option value="Absent">
Absent
</option>


</select>


</div>



</div>




<button class="form-btn" name="submit">

Save Attendance

</button>



</form>


</div>


</div>


</body>

</html>