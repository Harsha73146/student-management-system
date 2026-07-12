<?php

session_start();

include "includes/config.php";
$message = "";


if(isset($_POST['login'])){


$email = $_POST['email'];

$password = $_POST['password'];



$stmt = $conn->prepare(
"SELECT * FROM users WHERE email=?"
);


$stmt->bind_param(
"s",
$email
);


$stmt->execute();


$result = $stmt->get_result();



if($result->num_rows > 0){


$user = $result->fetch_assoc();



if(password_verify($password,$user['password'])){


$_SESSION['email']=$user['email'];


header("Location: admin/dashboard.php");

exit();


}

else{


$message="Invalid Password";


}



}
else{


$message="User not found";


}


}

?>


<!DOCTYPE html>

<html>

<head>

<title>Admin Login | Student Management System</title>

<link rel="stylesheet" href="assets/css/login.css">

</head>


<body>


<div class="login-container">


<div class="login-card">


<div class="logo">

🎓 SMS

</div>


<h2>
Admin Login
</h2>


<p>
Student Management System
</p>



<?php if(isset($message)){ ?>

<div class="login-message">

<?php echo htmlspecialchars($message); ?>

</div>

<?php } ?>




<form method="POST">



<div class="input-box">

<label>
Email
</label>


<input 
type="email"
name="email"
placeholder="Enter your email"
required>


</div>




<div class="input-box">

<label>
Password
</label>


<input 
type="password"
name="password"
placeholder="Enter your password"
required>


</div>




<button name="login">

Login

</button>



</form>



</div>


</div>



</body>

</html>