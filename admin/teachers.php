<?php

include "../includes/config.php";

session_start();


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}


$query = "SELECT * FROM teachers";

$result = mysqli_query($conn,$query);


?>


<!DOCTYPE html>
<html>

<head>

<title>Teachers</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">
<link rel="stylesheet" href="../assets/css/students.css">

</head>


<body>
<?php include "../includes/sidebar.php"; ?>


<div class="main">


<header>

<h2>
Teacher Management
</h2>


<a href="add_teacher.php">
Add Teacher
</a>


</header>



<table>


<tr>

<th>ID</th>
<th>Teacher ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Subject</th>
<th>Qualification</th>
<th>Action</th>

</tr>



<?php while($row=mysqli_fetch_assoc($result)){ ?>


<tr>


<td>
<?php echo $row['id']; ?>
</td>


<td>
<?php echo $row['teacher_id']; ?>
</td>


<td>
<?php echo $row['fullname']; ?>
</td>


<td>
<?php echo $row['email']; ?>
</td>


<td>
<?php echo $row['phone']; ?>
</td>


<td>
<?php echo $row['subject']; ?>
</td>


<td>
<?php echo $row['qualification']; ?>
</td>


<td>


<a href="edit_teacher.php?id=<?php echo $row['id']; ?>">
Edit
</a>


<a href="delete_teacher.php?id=<?php echo $row['id']; ?>">
Delete
</a>


</td>


</tr>


<?php } ?>


</table>


</div>


</body>

</html>