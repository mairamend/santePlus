<?php
function getAllPatients($conn, $search = null) {
    if($search) {
        $search = mysqli_real_escape_string($conn, "%$search%");
        return mysqli_query($conn, "SELECT * FROM patients WHERE nom LIKE '$search'");
    }
    return mysqli_query($conn, "SELECT * FROM patients");
}

function getPatientById($conn, $id) {
    $id = intval($id);
    return mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM patients WHERE id = $id"));
}

function calculerAge($date_naissance) {
    $aujourd_hui = new DateTime();
    $naissance = new DateTime($date_naissance);
    return $aujourd_hui->diff($naissance)->y;
}
?>