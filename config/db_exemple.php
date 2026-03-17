<?php

$host = "localhost";
$user = "Mon_UTILISATEUR";      
$password = "Mon_MOT_DE_PASSE"; 
$database = "Mon_BASE_DE_DONNEES"; 

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}
?>