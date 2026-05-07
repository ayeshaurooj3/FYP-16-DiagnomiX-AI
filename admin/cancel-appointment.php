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
        // ADMIN CAN UPDATE STATUS TO CANCELED
        $sql = $database->query("UPDATE appointment SET status='canceled' WHERE appoid='$id';");
        header("location: appointment.php");
    }
?>