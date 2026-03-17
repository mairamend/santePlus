<?php
require_once '../config/db.php';
$id = intval($_GET['id']);

$req = "SELECT rdv.*, m.nom as med_nom, p.nom as pat_nom, p.prenom as pat_prenom
        FROM rendezvous rdv
        JOIN medecins m ON rdv.medecin_id = m.id
        JOIN patients p ON rdv.patient_id = p.id
        WHERE rdv.id = $id";

$result = mysqli_query($conn, $req);

if (!$result) {
    header('Content-Type: application/json');
    echo json_encode(['error' => mysqli_error($conn)]);
    exit;
}

$data = mysqli_fetch_assoc($result);
// header('Content-Type: application/json');
echo json_encode($data);