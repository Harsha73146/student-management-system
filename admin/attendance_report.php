<?php

include "../includes/config.php";

session_start();


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}


$query = "SELECT * FROM students";

$result = mysqli_query($conn,$query);


?>


<!DOCTYPE html>

<html>

<head>

<title>Attendance Report</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>


<body>
<?php include "../includes/sidebar.php"; ?>


<div class="main">


<h2>
Student Attendance Report
</h2>



<table>


<tr>

<th>Student ID</th>

<th>Name</th>

<th>Total Classes</th>

<th>Present</th>

<th>Absent</th>

<th>Percentage</th>

</tr>



<?php while($student=mysqli_fetch_assoc($result)){



$student_id = $student['student_id'];



// Total attendance

$total_query = "SELECT COUNT(*) AS total FROM attendance WHERE student_id='$student_id'";

$total_result = mysqli_query($conn,$total_query);

$total_data = mysqli_fetch_assoc($total_result);

$total = $total_data['total'];



// Present count

$present_query = "SELECT COUNT(*) AS present FROM attendance WHERE student_id='$student_id' AND status='Present'";

$present_result = mysqli_query($conn,$present_query);

$present_data = mysqli_fetch_assoc($present_result);

$present = $present_data['present'];



// Absent count

$absent = $total - $present;



// Percentage

if($total > 0){

    $percentage = ($present / $total) * 100;

}
else{

    $percentage = 0;

}



?>


<tr>


<td>
<?php echo $student_id; ?>
</td>


<td>
<?php echo $student['fullname']; ?>
</td>


<td>
<?php echo $total; ?>
</td>


<td>
<?php echo $present; ?>
</td>


<td>
<?php echo $absent; ?>
</td>


<td>

<?php echo round($percentage,2); ?> %

</td>


</tr>


<?php } ?>


</table>


</div>


</body>

</html>