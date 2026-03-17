<?php 
session_start();
require_once '../config/db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = intval($_POST['id']);
    
    // Récupérer le user_id du médecin
    $sql = "SELECT user_id FROM medecins WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($res);
    $user_id = $row['user_id'];
    mysqli_stmt_close($stmt);

    //  Supprimer d'abord le médecin 
    $req = "DELETE FROM medecins WHERE id = ?";
    $stmt = mysqli_prepare($conn, $req);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    //  Ensuite supprimer l'utilisateur 
    $reqUser = "DELETE FROM utilisateurs WHERE id = ?";
    $stmtUser = mysqli_prepare($conn, $reqUser);
    mysqli_stmt_bind_param($stmtUser, "i", $user_id);
    
    if(mysqli_stmt_execute($stmtUser)){
        $_SESSION['success'] = "Médecin supprimé avec succès.";
    } else {
        $_SESSION['error'] = "Erreur lors de la suppression."; 
    }
    
    mysqli_stmt_close($stmtUser);
    mysqli_close($conn);
    header("Location: ../index.php?page=medecins");
    exit();
}
?>