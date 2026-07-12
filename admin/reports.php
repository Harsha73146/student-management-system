<?php

include "../includes/config.php";

session_start();


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}



$students = mysqli_query($conn,"SELECT COUNT(*) AS total FROM students");
$student_count = mysqli_fetch_assoc($students)['total'];


$teachers = mysqli_query($conn,"SELECT COUNT(*) AS total FROM teachers");
$teacher_count = mysqli_fetch_assoc($teachers)['total'];


$courses = mysqli_query($conn,"SELECT COUNT(*) AS total FROM courses");
$course_count = mysqli_fetch_assoc($courses)['total'];


$attendance = mysqli_query($conn,"SELECT COUNT(*) AS total FROM attendance");
$attendance_count = mysqli_fetch_assoc($attendance)['total'];


?>


<!DOCTYPE html>
<html>

<head>

<title>Reports</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>


<body>

<div class="layout">

<?php include "../includes/sidebar.php"; ?>


<div class="main">


<header>

<h2>
📊 System Reports
</h2>


</header>



<section class="cards">


<div class="card">

<h3>
👨‍🎓 Students
</h3>

<p>
<?php echo $student_count; ?>
</p>

</div>



<div class="card">

<h3>
👩‍🏫 Teachers
</h3>

<p>
<?php echo $teacher_count; ?>
</p>

</div>



<div class="card">

<h3>
📚 Courses
</h3>

<p>
<?php echo $course_count; ?>
</p>

</div>



<div class="card">

<h3>
📝 Attendance
</h3>

<p>
<?php echo $attendance_count; ?>
</p>

</div>


</section>




<div class="welcome">


<h1>
Academic Overview 📈
</h1>


<p>
View complete statistics of your Student Management System.
</p>


<br>


<a class="add-btn" href="attendance.php">

View Attendance Report

</a>


</div>



</div>


</body>

</html>