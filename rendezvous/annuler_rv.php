<?php 
session_start();
if (!isset($_GET['id'])) {
    header('Location: ../index.php?page=rendezvous');
    exit;
}
$id = intval($_GET['id']);
require_once '../config/db.php';
$res = mysqli_query($conn,"SELECT date_rv , heure_rv FROM rendezvous WHERE id = $id");
if(mysqli_num_rows($res) == 1){
    $rdv = mysqli_fetch_assoc($res);
    $dateTimeRdv = new DateTime(($rdv['date_rv']. ' ' .$rdv['heure_rv']));
    $maintenant = new DateTime();
    $diff_heure = abs($maintenant->getTimestamp() - $dateTimeRdv->getTimestamp());
    if($diff_heure < 7200){
        $_SESSION['error'] = "Vous ne pouvez pas annuler le rendez à moins de 2 heures du rendez vous";

    }
    else{
        $req = "UPDATE rendezvous 
                SET statut = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn,$req);
            if($stmt){
                $statut = "annulé";
                mysqli_stmt_bind_param($stmt,"si",$statut,$id);
                if(mysqli_stmt_execute($stmt)){
                    $_SESSION['success'] = "Rendez-vous annulé avec succés";
                }
                else{
                    $_SESSION['error'] = "Erreur :".mysqli_error($conn);
                }
                mysqli_stmt_close($stmt);
            }
            
    }

}
mysqli_close($conn);
header('Location: ../index.php?page=rendezvous');
exit();

?>