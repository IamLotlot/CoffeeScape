<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "coffeescape";

$conn = mysqli_connect($servername,$username,$password,$dbname);

if (!$conn) {
  echo "Connection Failed!";
  exit();
}