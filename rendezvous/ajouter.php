<?php
session_start();
require_once '../config/db.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $medecin_id = intval($_POST['medecin']);
    $patient_id = intval($_POST['patient']);
    $date = $_POST['date'];
    $heure = $_POST['heure'];
    $motif = mysqli_real_escape_string($conn,trim($_POST['motif']));
    if($medecin_id > 0 && $patient_id > 0 && !empty($date) && !empty($heure) && !empty($motif)){
        // On s'assure que la date et l'heure sont superieure à la date actuelle
        $dateTimeRdv = new DateTime(($date . ' ' .$heure));
        $dateTimeActuelle = new DateTime();
        if ($dateTimeRdv <= $dateTimeActuelle) {
            $_SESSION['error'] = "La date et l'heure doivent être dans le futur.";
            header("Location: ../index.php?page=rendezvous");
            exit();
        }
        // on verifie si le medecin n'a pas un rendez-vous  dans les 30 minutes autour de l'heure choisie
        $req = "SELECT id FROM rendezvous
                WHERE medecin_id = ? 
                And date_rv = ? 
                And statut = 'programmé'
                AND ABS(TIMESTAMPDIFF(
                        MINUTE, 
                        CONCAT(date_rv, ' ', heure_rv),  
                        CONCAT(?, ' ', ?)                  
                    )) < 30";
        $stmt = mysqli_prepare($conn,$req);
        mysqli_stmt_bind_param($stmt,"isss", $medecin_id,$date,$date,$heure);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        
        if(mysqli_stmt_num_rows($stmt) > 0){
            $_SESSION['error'] = "Ce médecin a déjà un rendez-vous dans les 30 minutes. Choisissez un autre créneau.";
         
            header("Location: ../index.php?page=rendezvous");
            exit();
        }
        mysqli_stmt_close($stmt);
        // Inserer le rendez vous
        $req1 = "INSERT INTO rendezvous(patient_id,medecin_id,date_rv,heure_rv,motif) 
        VALUES (?,?,?,?,?)";
        $stmt1 = mysqli_prepare($conn,$req1);
        mysqli_stmt_bind_param($stmt1,"iisss", $patient_id,$medecin_id,$date,$heure,$motif);
        if(mysqli_stmt_execute($stmt1)){
            $_SESSION['success'] = "Rendez-vous programmé avec succès.";
        }
        else{
            $_SESSION['error'] = "Erreur lors de l'enregistrement.";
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