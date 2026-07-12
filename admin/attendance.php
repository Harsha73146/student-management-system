<?php

include "../includes/config.php";

session_start();


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}


$query = "SELECT * FROM attendance";

$result = mysqli_query($conn,$query);


?>


<!DOCTYPE html>

<html>

<head>

<title>Attendance</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">
<link rel="stylesheet" href="../assets/css/students.css">

</head>


<body>
<?php include "../includes/sidebar.php"; ?>


<div class="main">


<header>

<h2>
📝 Attendance Management
</h2>


<a class="add-btn" href="add_attendance.php">
+ Mark Attendance
</a>


</header>



<div class="table-box">


<table>


<tr>

<th>ID</th>
<th>Student ID</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>

</tr>



<?php while($row=mysqli_fetch_assoc($result)){ ?>


<tr>


<td>
<?php echo htmlspecialchars($row['id']); ?>
</td>


<td>
👨‍🎓 <?php echo htmlspecialchars($row['student_id']); ?>
</td>


<td>
📅 <?php echo htmlspecialchars($row['date']); ?>
</td>


<td>

<?php if($row['status']=="Present"){ ?>

<span class="present">
Present
</span>


<?php }else{ ?>


<span class="absent">
Absent
</span>


<?php } ?>


</td>



<td>


<a class="edit-btn"
href="edit_attendance.php?id=<?php echo $row['id']; ?>">
✏ Edit
</a>



<a class="delete-btn"
href="delete_attendance.php?id=<?php echo $row['id']; ?>">
🗑 Delete
</a>


</td>


</tr>


<?php } ?>


</table>


</div>


</div>


</body>

</html>