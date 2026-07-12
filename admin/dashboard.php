<?php

session_start();

include "../includes/config.php";


$student_query = "SELECT COUNT(*) AS total_students FROM students";
$teacher_query = "SELECT COUNT(*) AS total_teachers FROM teachers";
$course_query = "SELECT COUNT(*) AS total_courses FROM courses";

// Attendance Percentage

$total_attendance_query = "SELECT COUNT(*) AS total FROM attendance";

$total_attendance_result = mysqli_query($conn,$total_attendance_query);

$total_attendance_data = mysqli_fetch_assoc($total_attendance_result);

$total_attendance = $total_attendance_data['total'];



$present_query = "SELECT COUNT(*) AS present FROM attendance WHERE status='Present'";

$present_result = mysqli_query($conn,$present_query);

$present_data = mysqli_fetch_assoc($present_result);

$total_present = $present_data['present'];



if($total_attendance > 0){

    $attendance_percentage = ($total_present / $total_attendance) * 100;

}
else{

    $attendance_percentage = 0;

}

$course_result = mysqli_query($conn,$course_query);

$course_data = mysqli_fetch_assoc($course_result);

$total_courses = $course_data['total_courses'];

$teacher_result = mysqli_query($conn,$teacher_query);

$teacher_data = mysqli_fetch_assoc($teacher_result);

$total_teachers = $teacher_data['total_teachers'];

$student_result = mysqli_query($conn,$student_query);

$student_data = mysqli_fetch_assoc($student_result);

$total_students = $student_data['total_students'];


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard | Student Management System</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>


<body>


<div class="sidebar">

    <div class="logo">
        🎓 ACME
    </div>


    <ul>

<li class="active">

<a href="dashboard.php">
🏠 Dashboard
</a>

</li>


<li>

<a href="students.php">
👨‍🎓 Students
</a>

</li>


<li>

<a href="teachers.php">
👩‍🏫 Teachers
</a>

</li>


<li>

<a href="courses.php">
📚 Courses
</a>

</li>


<li>

<a href="attendance.php">
📝 Attendance
</a>

</li>


<li>

<a href="attendance_report.php">
📊 Reports
</a>

</li>


<li>

<a href="#">
⚙ Settings
</a>

</li>


</ul>


</div>



<div class="main">


<header>

    <h2>
        Student Management System
    </h2>


    <div class="profile">

        👤 Admin

        <a href="../logout.php">
            Logout
        </a>

    </div>


</header>

<section class="hero-box">


<div class="hero-text">

<h1>
Welcome 👋
</h1>


<p>
Manage students, teachers, courses and academic information from one powerful dashboard.
</p>



</div>



<div class="hero-icon">

🎓

</div>


</section>

<section class="charts">

<div class="chart-box">

<h2>
Attendance Overview
</h2>


<canvas id="attendanceChart"></canvas>


</div>


</section>

<section class="analytics-grid">


<div class="chart-box">


<h2>
Students & Teachers
</h2>


<canvas id="peopleChart"></canvas>


</div>



<div class="chart-box">


<h2>
Courses Overview
</h2>


<canvas id="courseChart"></canvas>


</div>



</section>



<section class="cards">


<div class="card">

<div class="card-icon">
👨‍🎓
</div>

<h3>
Students
</h3>

<p>
<?php echo $total_students; ?>
</p>

<span>
Total Registered Students
</span>

</div>


<div class="card">

<div class="card-icon">
👩‍🏫
</div>

<h3>
Teachers
</h3>

<p>
<?php echo $total_teachers; ?>
</p>

<span>
Total Teaching Staff
</span>

</div>



<div class="card">

<div class="card-icon">
📚
</div>

<h3>
Courses
</h3>

<p>
<?php echo $total_courses; ?>
</p>

<span>
Available Courses
</span>

</div>



<div class="card">

<div class="card-icon">
📊
</div>

<h3>
Attendance
</h3>

<p>
<?php echo round($attendance_percentage,2); ?>%
</p>

<span>
Overall Attendance
</span>

</div>


</section>



</div>

<script>

const ctx = document.getElementById('attendanceChart');


new Chart(ctx, {

type:'doughnut',

data:{

labels:[
'Present',
'Absent'
],

datasets:[{

data:[

<?php echo $total_present; ?>,

<?php echo $total_attendance-$total_present; ?>

]

}]

},


});

</script>
<script>


new Chart(

document.getElementById('peopleChart'),

{

type:'bar',

data:{


labels:[

'Students',

'Teachers'

],


datasets:[{

label:'Total',

data:[

<?php echo $total_students; ?>,

<?php echo $total_teachers; ?>

]


}]


}

}

);




new Chart(

document.getElementById('courseChart'),

{

type:'pie',

data:{


labels:[

'Courses'

],


datasets:[{


data:[

<?php echo $total_courses; ?>

]


}]


}

}

);


</script>

</body>

</html>