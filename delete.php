<?php
$host="localhost";
$BD="pinkie";
$user="root";
$MD="";
$matsup=$_GET["mat"];

$conex=new PDO("mysql:host=$host;dbname=$BD;port=3307",$user,$MD);
$conex->query("DELETE FROM employes WHERE mat=$matsup");
header("location:affichage.php");
?>
