<?php
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db = "finzz";

    $con = mysqli_connect($host, $user, $pass, $db);

    if(!$con){
        echo "<script>alert('Failed to connect')</script>";
    }
?>