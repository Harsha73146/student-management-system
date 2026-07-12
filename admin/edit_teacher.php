<?php

include "../includes/config.php";

session_start();


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}



if(!isset($_GET['id'])){

    header("Location: teachers.php");
    exit();

}



$id = $_GET['id'];



// Get teacher data securely

$stmt = $conn->prepare(

"SELECT * FROM teachers WHERE id=?"

);


$stmt->bind_param(

"i",

$id

);


$stmt->execute();


$result = $stmt->get_result();


$teacher = $result->fetch_assoc();



if(!$teacher){

    echo "Teacher not found";
    exit();

}




// Update teacher


if(isset($_POST['update'])){


$teacher_id = $_POST['teacher_id'];

$fullname = $_POST['fullname'];

$email = $_POST['email'];

$phone = $_POST['phone'];

$subject = $_POST['subject'];

$qualification = $_POST['qualification'];




$update = $conn->prepare(

"UPDATE teachers SET

teacher_id=?,
fullname=?,
email=?,
phone=?,
subject=?,
qualification=?

WHERE id=?"

);



$update->bind_param(

"ssssssi",

$teacher_id,
$fullname,
$email,
$phone,
$subject,
$qualification,
$id

);



if($update->execute()){


header("Location: teachers.php");

exit();


}



}



?>


<!DOCTYPE html>

<html>

<head>

<title>Edit Teacher</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>


<body>


<?php include "../includes/sidebar.php"; ?>


<div class="main">


<header>

<h2>
✏ Edit Teacher
</h2>

</header>



<div class="form-container">


<form method="POST">



<div class="form-grid">



<div class="form-group">

<label>
Teacher ID
</label>


<input
type="text"
name="teacher_id"
value="<?php echo htmlspecialchars($teacher['teacher_id']); ?>"
required>


</div>




<div class="form-group">

<label>
Full Name
</label>


<input
type="text"
name="fullname"
value="<?php echo htmlspecialchars($teacher['fullname']); ?>"
required>


</div>




<div class="form-group">

<label>
Email
</label>


<input
type="email"
name="email"
value="<?php echo htmlspecialchars($teacher['email']); ?>"
required>


</div>




<div class="form-group">

<label>
Phone
</label>


<input
type="text"
name="phone"
value="<?php echo htmlspecialchars($teacher['phone']); ?>">


</div>




<div class="form-group">

<label>
Subject
</label>


<input
type="text"
name="subject"
value="<?php echo htmlspecialchars($teacher['subject']); ?>">


</div>




<div class="form-group">

<label>
Qualification
</label>


<input
type="text"
name="qualification"
value="<?php echo htmlspecialchars($teacher['qualification']); ?>">


</div>



</div>




<button class="form-btn" name="update">

Update Teacher

</button>



</form>


</div>


</div>


</body>

</html>