<?php

include "../includes/config.php";

session_start();


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}



if(!isset($_GET['id'])){

    header("Location: attendance.php");
    exit();

}



$id = $_GET['id'];



// Get attendance data securely

$stmt = $conn->prepare(

"SELECT * FROM attendance WHERE id=?"

);


$stmt->bind_param(

"i",

$id

);


$stmt->execute();


$result = $stmt->get_result();


$attendance = $result->fetch_assoc();



if(!$attendance){

    echo "Attendance record not found";
    exit();

}




// Update attendance securely

if(isset($_POST['update'])){


$student_id = $_POST['student_id'];

$date = $_POST['date'];

$status = $_POST['status'];




$update = $conn->prepare(

"UPDATE attendance SET

student_id=?,
date=?,
status=?

WHERE id=?"

);



$update->bind_param(

"sssi",

$student_id,
$date,
$status,
$id

);



if($update->execute()){


header("Location: attendance.php");

exit();


}



}



?>


<!DOCTYPE html>

<html>

<head>

<title>Edit Attendance</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>


<body>


<?php include "../includes/sidebar.php"; ?>


<div class="main">


<header>

<h2>
✏ Edit Attendance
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
value="<?php echo htmlspecialchars($attendance['student_id']); ?>"
required>


</div>




<div class="form-group">

<label>
Date
</label>


<input
type="date"
name="date"
value="<?php echo htmlspecialchars($attendance['date']); ?>"
required>


</div>




<div class="form-group">

<label>
Status
</label>


<select name="status">


<option>
<?php echo htmlspecialchars($attendance['status']); ?>
</option>


<option>
Present
</option>


<option>
Absent
</option>


</select>


</div>



</div>




<button class="form-btn" name="update">

Update Attendance

</button>



</form>


</div>


</div>


</body>

</html>