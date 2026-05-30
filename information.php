<?php
$host="localhost";
$BD="pinkie";
$user="root";
$MD="";

$conex=new PDO("mysql:host=$host;dbname=$BD;port=3307",$user,$MD);
$mat=$_POST["mat"];
$nom=$_POST["nom"];
$prenom=$_POST["prenom"];
$salaire=$_POST["salaire"];
$sexe=$_POST["sexe"];
$poste=$_POST["poste"];


$conex->query("INSERT INTO employes (mat,nom,prenom,salaire,sexe,poste) VALUES ($mat, '$nom', '$prenom', $salaire,'$sexe','$poste')");
   header("location:affichage.php");

 
?>