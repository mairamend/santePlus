<?php
session_start();
require_once '../config/db.php';
$id_rdv = intval($_GET['id']);
$statut = $_GET['statut'];
$medecin_id = $_SESSION['id'];
$statutsAutorisés = ['effectué', 'absent'];
if (!in_array($statut, $statutsAutorisés)) {
    $_SESSION['error'] = "Statut invalide.";
    header("Location: ../medecin_index.php?page=rendezvous");
    exit();
}
     $stmt = mysqli_prepare($conn,
            "UPDATE rendezvous SET statut = ? WHERE id = ? AND medecin_id = ?"
        );
        mysqli_stmt_bind_param($stmt, "sii", $statut, $id_rdv, $medecin_id); 
        if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
            $_SESSION['success'] = "Statut mis à jour avec succès.";
        } else {
            $_SESSION['error'] = "Impossible de modifier ce rendez-vous.";
        }

mysqli_stmt_close($stmt);
mysqli_close($conn);  
header("Location: ../index.php?page=rendezvous");
    exit();
?>