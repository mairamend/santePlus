<?php
    session_start();
    if($_SERVER['REQUEST_METHOD']=='POST'){
        // var_dump($_POST);
        include "../config/db.php";
        $login =  mysqli_real_escape_string($conn, $_POST['email']);
        $mot_de_passe = $_POST['mot_de_passe'];
        $sql = "SELECT * FROM utilisateurs WHERE email = '$login'";
        $result = mysqli_query($conn,$sql);
        if(mysqli_num_rows($result) === 1){
            $user = mysqli_fetch_assoc($result);
            if(password_verify($mot_de_passe,$user['mot_de_passe'])){
               
                if($user['role'] == 'medecin'){
                    $stmt = mysqli_prepare($conn, "SELECT id FROM medecins WHERE user_id = ?");
                    mysqli_stmt_bind_param($stmt, "i", $user['id']);
                    mysqli_stmt_execute($stmt);
                    $result = mysqli_stmt_get_result($stmt);
                    $medecin = mysqli_fetch_assoc($result);
                    $_SESSION['id'] = $medecin['id']; 
                }
                else{
                        $_SESSION['id'] = $user['id'];
                }
                
                $_SESSION['role'] = $user['role'];
                $_SESSION['nom'] = $user['nom'];
                
                header("Location: ../index.php");
                exit();
            }
            else{
                $_SESSION['error'] =  "Mot de pass incorrect.";
                header("Location: ../login.php");
                exit();
            }
        }
        $_SESSION['error'] = "email introuvable";
        header("Location: ../login.php");
        exit();
        
        
    }
?>