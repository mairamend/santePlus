<?php
session_start();
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $id = trim($_POST['id']);
        $nom = trim($_POST['nom']);
        $prenom = trim($_POST['prenom']);
        $date_naissance = trim($_POST['date_naissance']);
        $telephone = trim($_POST['telephone']);
        $adresse = trim($_POST['adresse']);
        if(!empty($nom) && !empty($prenom) && !empty($date_naissance) && !empty($telephone) && !empty($adresse)){
            require_once '../config/db.php';
            $req = "UPDATE patients 
            SET  nom = ?, prenom = ?, date_naissance = ?, telephone = ? , adresse = ?
            WHERE id = ?";
            $stmt = mysqli_prepare($conn,$req);
            if($stmt){
                mysqli_stmt_bind_param($stmt,"sssssi",$nom,$prenom,$date_naissance,$telephone,$adresse,$id);
                if(mysqli_stmt_execute($stmt)){
                    $_SESSION['success'] = "Modification enregistrer avec succés";
                }
                else{
                    $_SESSION['error'] = "Erreur :".mysqli_error($conn);
                }
                mysqli_stmt_close($stmt);
            }
            mysqli_close($conn);
        }
        else{
              $_SESSION['error'] = "Veuillez remplir tous les champs.";
        }
        header('Location: ../index.php?page=patients');

    }
?>