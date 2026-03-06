<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "site";

$conn = new mysqli("localhost","root","","site");


if($conn->connect_error){
die("DB hata");
}
?>
