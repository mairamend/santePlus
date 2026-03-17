<?php
session_start();
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $id = intval($_POST['id']);
        $nom = trim($_POST['nom']);
        $specialite = trim($_POST['specialite']);
        $email = trim($_POST['email']);
        $telephone = trim($_POST['telephone']);
        $id_user = intval($_POST['user_id']);
        if(!empty($nom) && !empty($specialite) && !empty($email) && !empty($telephone)){
            require_once '../config/db.php';
            $reqUser = "UPDATE utilisateurs 
            SET nom = ?, email = ? where id = ?";
            $stmtUser = mysqli_prepare($conn,$reqUser);
            if($stmtUser){
                mysqli_stmt_bind_param($stmtUser,"ssi",$nom,$email,$id_user);
                if(mysqli_stmt_execute($stmtUser)){
                    $_SESSION['success'] = "Modification enregistrer avec succés";
                    
                }
                else{
                    $_SESSION['error'] = "Erreur :".mysqli_error($conn);
                    
                }
                mysqli_stmt_close($stmtUser);
                
            }
            $req = "UPDATE medecins 
            SET  nom = ?, specialite = ?, email = ?, telephone = ? 
            WHERE id = ?";
            $stmt = mysqli_prepare($conn,$req);
            if($stmt){
                mysqli_stmt_bind_param($stmt,"ssssi",$nom,$specialite,$email,$telephone,$id);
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
        header('Location: ../index.php?page=medecins');

    }
?>