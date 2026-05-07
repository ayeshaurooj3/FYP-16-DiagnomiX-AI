<?php
    session_start();
    if(isset($_SESSION["user"])){
        if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
            header("location: ../login.php");
            exit();
        }
    }else{
        header("location: ../login.php");
        exit();
    }
    
    if($_GET){
        include("../connection.php");
        $id = $_GET["id"];
        // ONLY ADMIN CAN HARD DELETE FROM THE TABLE
        $sql = $database->query("DELETE FROM appointment WHERE appoid='$id';");
        header("location: appointment.php");
    }
?>