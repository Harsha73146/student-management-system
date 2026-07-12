<?php

include "../includes/config.php";

session_start();


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}


$message="";


if(isset($_POST['submit'])){


$teacher_id = $_POST['teacher_id'];

$fullname = $_POST['fullname'];

$email = $_POST['email'];

$phone = $_POST['phone'];

$subject = $_POST['subject'];

$qualification = $_POST['qualification'];




$stmt = $conn->prepare(

"INSERT INTO teachers

(teacher_id, fullname, email, phone, subject, qualification)

VALUES

(?,?,?,?,?,?)"

);



$stmt->bind_param(

"ssssss",

$teacher_id,
$fullname,
$email,
$phone,
$subject,
$qualification

);



if($stmt->execute()){


$message="Teacher Added Successfully";


}

else{


$message="Error Adding Teacher";


}



}


?>


<!DOCTYPE html>

<html>

<head>

<title>Add Teacher</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>


<body>


<?php include "../includes/sidebar.php"; ?>


<div class="main">


<header>

<h2>
➕ Add New Teacher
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
Teacher ID
</label>


<input
type="text"
name="teacher_id"
placeholder="Enter Teacher ID"
required>


</div>




<div class="form-group">

<label>
Full Name
</label>


<input
type="text"
name="fullname"
placeholder="Enter Full Name"
required>


</div>




<div class="form-group">

<label>
Email
</label>


<input
type="email"
name="email"
placeholder="Enter Email"
required>


</div>




<div class="form-group">

<label>
Phone
</label>


<input
type="text"
name="phone"
placeholder="Enter Phone">


</div>




<div class="form-group">

<label>
Subject
</label>


<input
type="text"
name="subject"
placeholder="Enter Subject">


</div>




<div class="form-group">

<label>
Qualification
</label>


<input
type="text"
name="qualification"
placeholder="Enter Qualification">


</div>



</div>




<button class="form-btn" name="submit">

Add Teacher

</button>



</form>


</div>


</div>


</body>

</html>