<?php
$n=$_GET["n"];
$j=$_GET["j"];
$s=$_GET["s"];
$t=$_GET["t"];
require_once"database.php";
$sql="insert into `Product` values(null,'$n','$j','$s','$t');";
$conn->query($sql);
header("Location:index.php");
