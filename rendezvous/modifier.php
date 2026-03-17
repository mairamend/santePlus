<?php
session_start();
require_once '../config/db.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = intval($_POST['id']);
    $medecin_id = intval($_POST['medecin_id']);
    $date = $_POST['date'];
    $heure = $_POST['heure'];
    $motif = mysqli_real_escape_string($conn,trim($_POST['motif']));
    if(!empty($date) && !empty($heure) && !empty($motif)){
        // On s'assure que la date et l'heure sont superieure à la date actuelle
        $dateTimeRdv = new DateTime(($date . ' ' .$heure));
        $dateTimeActuelle = new DateTime();
        if ($dateTimeRdv <= $dateTimeActuelle) {
            $_SESSION['error'] = "La date et l'heure doivent être dans le futur.";
            header("Location: ../index.php?page=rendezvous");
            exit();
        }
        // on verifie si le medecin n'a pas rendez dans les 3à minutes autour de l'heure choisie
        $req = "SELECT id FROM rendezvous
                WHERE medecin_id = ? 
                And date_rv = ? 
                And statut = 'programmé'
                AND ABS(TIMESTAMPDIFF(MINUTE, heure_rv, ?)) < 30
                AND id != ? ";
        $stmt = mysqli_prepare($conn,$req);
        mysqli_stmt_bind_param($stmt,"issi", $medecin_id,$date,$heure,$id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if(mysqli_stmt_num_rows($stmt) > 0){
            $_SESSION['error'] = "Ce médecin a déjà un rendez-vous dans les 30 minutes. Choisissez un autre créneau.";
            // echo "$_SESSION['error']";
            header("Location: ../index.php?page=rendezvous");
            exit();
        }
        mysqli_stmt_close($stmt);
        // Inserer le rendez vous
        $req1 = "UPDATE rendezvous 
                 SET date_rv = ?, heure_rv = ? ,motif = ?
                 WHERE id = ?";
                
        $stmt1 = mysqli_prepare($conn,$req1);
        mysqli_stmt_bind_param($stmt1,"sssi", $date,$heure,$motif,$id);
        if(mysqli_stmt_execute($stmt1)){
            $_SESSION['success'] = "Rendez-vous modifié avec succès.";
        }
        else{
            $_SESSION['error'] = "Erreur lors de la modification : " .mysqli_error($conn);
        }
        mysqli_stmt_close($stmt1);
        mysqli_close($conn);
        header("Location: ../index.php?page=rendezvous");
        exit();
    }
    else{
        $_SESSION['error'] = "Tous les champs sont obligatoires";
        header("Location: ../index.php?page=rendezvous");
    }

}
 ?>