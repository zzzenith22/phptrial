<?php
include "db.php";
include "query.php";

    $idNumber = $_POST['idNumber']; 
    $name = $_POST['name']; 
    $yearOfBirth = $_POST['yearOfBirth']; 
    date_default_timezone_set("Asia/Manila");
    $currentYear = date("Y");
    $age = $currentYear - $yearOfBirth;

    addData($idNumber, $name, $yearOfBirth, $age, $con);
    
    header("refresh:2; url=index.html")
?>