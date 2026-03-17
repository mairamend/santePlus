<?php 
    session_start();
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $nom = trim($_POST['nom']);
        $prenom = trim($_POST['prenom']);
        $date_naissance = trim($_POST['date_naissance']);
        $tel = trim($_POST['telephone']);
        $adresse = trim($_POST['adresse']);
        if(!empty($nom) && !empty($prenom) && !empty($date_naissance) && !empty($tel) && !empty($adresse)){
            require_once '../config/db.php';
            $req = "INSERT INTO patients (nom,prenom,date_naissance,telephone,adresse)
            VALUE (?,?,?,?,?)";
            $stmt = mysqli_prepare($conn,$req);
            if(!$stmt){
                $_SESSION['error'] = "Erreur de preparation : " .mysqli_error($conn);
                 header('Location: ../index.php?page=patients');
                 exit();

            }
            mysqli_stmt_bind_param($stmt,"sssss",$nom,$prenom,$date_naissance,$tel,$adresse);
            if(mysqli_stmt_execute($stmt)){
                $_SESSION['success'] = "Insertion reussie";
               
                header('Location: ../index.php?page=patients');
                exit();
                
            }
            else{
                  $_SESSION['error'] = "Erreur insertion patient: " . mysqli_error($conn);
                   header('Location: ../index.php?page=patients');
                   exit();
            }
            mysqli_stmt_close($stmt);
            mysqli_close($conn);
        }
    }
?>