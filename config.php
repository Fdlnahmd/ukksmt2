<?php
/**
 * using mysqli_connect for database connection
 */

$server = "localhost";
$user = "root";
$pass = "";
$database = "uprakxi";

 
$mysqli = mysqli_connect($server, $user, $pass, $database);
?>