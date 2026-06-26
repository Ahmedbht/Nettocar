<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "nettocar";

$con = mysqli_connect($host, $user, $password, $database);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($con, "utf8");
?>