<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "ccdb_activos_fijos";

$conn = new mysqli($host,$user,$pass,$db);

if($conn->connect_error){
die("Error conexión");
}

$conn->set_charset("utf8");
?>