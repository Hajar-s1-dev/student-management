<?php
$host="localhost";
$BD="pinkie";
$user="root";
$MD="";
$matupd=$_GET["mat"];

$conex=new PDO("mysql:host=$host;dbname=$BD;port=3307",$user,$MD);
if (!empty($_POST["nom"])&&!empty($_POST["prenom"])&&!empty($_POST["salaire"])&&!empty($_POST["sexe"])&&!empty($_POST["poste"]))
    {
        $newMat = $_POST["mat"];
        $newNom=$_POST["nom"];
        $newPrenom=$_POST["prenom"];
        $newSalaire=$_POST["salaire"];
        $newSexe=$_POST["sexe"];
        $newPoste=$_POST["poste"];
        try{
            $conex->query("UPDATE employes SET mat=$newMat ,nom='$newNom' ,prenom='$newPrenom',salaire=$newSalaire,sexe='$newSexe',poste='$newPoste' WHERE mat=$newMat");
            header("location:affichage.php");
        }
        catch(Exception $e){
            echo "your error is $e";
        }
    }



?>