<?php

include "../includes/config.php";

session_start();


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}

?>


<!DOCTYPE html>

<html>

<head>

<title>Settings</title>

<link rel="stylesheet" href="../assets/css/dashboard.css">

</head>


<body>


<?php include "../includes/sidebar.php"; ?>


<div class="main">


<header>

<h2>
⚙ Settings
</h2>

</header>


<div class="settings-container">


<div class="setting-card">

<h2>
👤 Admin Profile
</h2>

<p>
<?php echo $_SESSION['email']; ?>
</p>

</div>



<div class="setting-card">

<h2>
🔐 Security
</h2>

<p>
Change password and security settings.
</p>

</div>



<div class="setting-card">

<h2>
💻 System Information
</h2>

<p>
Student Management System
</p>

</div>



</div>


</div>


</body>

</html>