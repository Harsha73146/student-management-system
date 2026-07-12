<?php

include "../includes/config.php";

session_start();

if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}


$search = "";

if(isset($_GET['search'])){

    $search = $_GET['search'];

    $query = "SELECT * FROM students 
              WHERE student_id LIKE '%$search%'
              OR fullname LIKE '%$search%'
              OR email LIKE '%$search%'
              OR course LIKE '%$search%'";

}
else{

    $query = "SELECT * FROM students";

}


$result = mysqli_query($conn,$query);

$result = mysqli_query($conn,$query);


?>


<!DOCTYPE html>
<html>

<head>

<title>Students</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">
<link rel="stylesheet" href="../assets/css/students.css">

</head>


<body>
<?php include "../includes/sidebar.php"; ?>


<div class="main">


<header>

<h2>
Student Management
</h2>

<form method="GET">

<input 
type="text"
name="search"
placeholder="Search Student..."
value="<?php echo $search; ?>"
>


<button type="submit">
Search
</button>

</form>


<a href="add_student.php">
Add Student
</a>


</header>



<table border="1" width="100%" cellpadding="10">


<tr>

<th>Photo</th>
<th>ID</th>
<th>Student ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Course</th>
<th>Action</th>

</tr>



<?php while($row=mysqli_fetch_assoc($result)){ ?>


<tr>

<td>

<img src="../uploads/students/<?php echo $row['photo']; ?>"
width="60"
height="60"
style="border-radius:50%; object-fit:cover;">

</td>


<td>
<?php echo $row['id']; ?>
</td>


<td>
<?php echo $row['student_id']; ?>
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
<?php echo $row['course']; ?>
</td>


<td>

<a href="edit_student.php?id=<?php echo $row['id']; ?>">
Edit
</a>


<a href="delete_student.php?id=<?php echo $row['id']; ?>">
Delete
</a>


</td>


</tr>


<?php } ?>


</table>


</div>


</body>

</html>