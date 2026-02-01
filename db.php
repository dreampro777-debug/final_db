<?php
    $conn = new mysqli('localhost','root','','finaldb');

    if ($conn -> connect_error){
        die('Error connected :'.$conn -> connect_error);
    }
?>