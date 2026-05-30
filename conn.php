<?php
$server= "localhost"; 
$username= "root"; 
$password= ""; 
$dbname= "dbcreamline";
$tablelogin = "tblusers";


$conn = mysqli_connect("$server", "$username", "$password", "$dbname")
or die("cannot connect to db");

if (mysqli_connect_errno())
    {
        echo "Failed to connect to MySQL: " . mysqli_connect_error();
    }
?>