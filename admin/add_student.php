<?php

include "../includes/config.php";

session_start();


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}


$message="";


if(isset($_POST['submit'])){


$student_id = $_POST['student_id'];
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$date = $_POST['date'];
$address = $_POST['address'];
$course = $_POST['course'];



/* IMAGE SECURITY */


$photo = "";


if(isset($_FILES['photo']) && $_FILES['photo']['error']==0){


$file = $_FILES['photo'];


$allowed = [
    "jpg",
    "jpeg",
    "png"
];


$file_extension = strtolower(
    pathinfo($file['name'], PATHINFO_EXTENSION)
);



if(!in_array($file_extension,$allowed)){


$message="Only JPG, JPEG and PNG images allowed";


exit();


}



if($file['size'] > 2000000){


$message="Image size must be less than 2MB";


exit();


}



$new_photo_name = time().".".$file_extension;


$upload_path = "../uploads/students/".$new_photo_name;



move_uploaded_file(
    $file['tmp_name'],
    $upload_path
);



$photo = $new_photo_name;



}



/* PREPARED STATEMENT */


$stmt = $conn->prepare(

"INSERT INTO students

(student_id, fullname, email, phone, gender, date_of_birth, address, course, photo)

VALUES

(?,?,?,?,?,?,?,?,?)"

);



$stmt->bind_param(

"sssssssss",

$student_id,
$fullname,
$email,
$phone,
$gender,
$date,
$address,
$course,
$photo

);




if($stmt->execute()){


$message="Student Added Successfully!";


}

else{


$message="Error Adding Student";


}



}


?>


<!DOCTYPE html>

<html>

<head>

<title>Add Student</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>


<body>


<?php include "../includes/sidebar.php"; ?>


<div class="main">


<header>

<h2>
➕ Add New Student
</h2>

</header>



<div class="form-container">


<?php if($message!=""){ ?>

<p class="message">
<?php echo htmlspecialchars($message); ?>
</p>

<?php } ?>



<form method="POST" enctype="multipart/form-data">


<div class="form-grid">



<div class="form-group">

<label>
Student ID
</label>

<input 
type="text"
name="student_id"
placeholder="Enter Student ID"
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
placeholder="Enter Phone Number">

</div>




<div class="form-group">

<label>
Gender
</label>


<select name="gender">

<option value="Male">
Male
</option>


<option value="Female">
Female
</option>


</select>


</div>




<div class="form-group">

<label>
Date of Birth
</label>


<input 
type="date"
name="date">


</div>




<div class="form-group">

<label>
Course
</label>


<input 
type="text"
name="course"
placeholder="Enter Course">


</div>




<div class="form-group">

<label>
Student Photo
</label>


<input 
type="file"
name="photo"
required>


</div>



</div>



<div class="form-group">

<label>
Address
</label>


<textarea 
name="address"
placeholder="Enter Address">
</textarea>


</div>




<button class="form-btn" name="submit">

Add Student

</button>



</form>


</div>


</div>


</body>

</html>