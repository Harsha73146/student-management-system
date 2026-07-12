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
    "DELETE FROM students WHERE id=?"
);



$stmt->bind_param(
    "i",
    $id
);



if($stmt->execute()){


    header("Location: students.php");

    exit();


}
else{


    echo "Error deleting student";


}



}



?>