<?php 
session_start();
require_once '../config/db.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = intval($_POST['id']);
    $req = "DELETE FROM patients WHERE id = ?";
    $stmt = mysqli_prepare($conn,$req);
    mysqli_stmt_bind_param($stmt,"i",$id);
    if(mysqli_stmt_execute($stmt)){
        $_SESSION['success'] = "patient supprimé avec succès.";
    }
    else{
       $_SESSION['error'] = "Erreur lors de la suppression."; 
    }
    
       mysqli_stmt_close($stmt);
       mysqli_close($conn);
       header("Location: ../index.php?page=patients");
       exit();
    
}
?>