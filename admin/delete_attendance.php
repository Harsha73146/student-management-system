<?php

include "../includes/config.php";

session_start();


if(!isset($_SESSION['email'])){

    header("Location: ../login.php");
    exit();

}



if(isset($_GET['id'])){


$id = $_GET['id'];



$stmt = $conn->prepare(

    "DELETE FROM attendance WHERE id=?"

);



$stmt->bind_param(

    "i",

    $id

);



if($stmt->execute()){


    header("Location: attendance.php");

    exit();


}
else{


    echo "Error deleting attendance";


}



}


?>