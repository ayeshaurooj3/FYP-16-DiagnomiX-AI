<?php

    $database= new mysqli("localhost","root","","diagnomix");
    if ($database->connect_error){
        die("Connection failed:  ".$database->connect_error);
    }

?>