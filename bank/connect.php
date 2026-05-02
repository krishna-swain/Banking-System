<?php
session_start();

$conn = mysqli_connect("localhost","root","","bank",3308);

if(!$conn){
    die("Connection Failed");
}

?>