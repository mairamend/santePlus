<?php
session_start();
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    require_once '../config/db.php';
    $user_id = intval($_POST['user_id']);
    $medecin_id = intval($_POST['medecin_id']);
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $tel = trim($_POST['telephone']);
    $specialite = trim($_POST['specialite']);
    $mot_de_passe = trim($_POST['password']);
    if(empty($nom) && empty($email) && empty($tel) && empty($specialite) && empty($mot_de_passe) ){
        $_SESSION['error'] = "Tous les champs sont obligatoires";
        header('Location: ../index.php?page=mon-profil');
        exit();
    }
    if(strlen($mot_de_passe) < 8){
                $_SESSION['error'] = "Mot de passe trop court ,Au moins 8 caractères";
                header('Location: ../index.php?page=mon-profil');
                 exit();

    }
    $requser = "UPDATE utilisateurs 
     SET nom = ?, email = ?, mot_de_passe = ? 
     WHERE id = $user_id";
    $stmtUser = mysqli_prepare($conn,$requser);
    if($stmtUser){
        mysqli_stmt_bind_param($stmtUser,"sss",$nom,$email,$mot_de_passe);
        if(mysqli_stmt_execute($stmtUser)){
            $_SESSION['success'] = "Modification enregistrer avec succés";
            header('Location: ../index.php?page=mon-profil');
                 exit();
        }
        else{
            $_SESSION['error'] = "Erreur :".mysqli_error($conn);
            header('Location: ../index.php?page=mon-profil');
                 exit();
        }
        mysqli_stmt_close($stmtUser);
        
    }
    $reqMed = "UPDATE medecins 
        SET nom = ?,specialite = ?, email = ?, telephone = ? 
        WHERE id = $user_id";
    $stmtMed = mysqli_prepare($conn,$reqMed);
    if($stmtMed){
        mysqli_stmt_bind_param($stmtMed,"ssss",$nom, $specialite,$email,$telephone);
        if(mysqli_stmt_execute($stmtMed)){
            $_SESSION['success'] = "Modification enregistrer avec succés";
            header('Location: ../index.php?page=mon-profil');
                 exit();
        }
        else{
            $_SESSION['error'] = "Erreur :".mysqli_error($conn);
            header('Location: ../index.php?page=mon-profil');
                 exit();
        }
        mysqli_stmt_close($stmtMed);
        
    }
    mysqli_close($conn);
   

}
?>