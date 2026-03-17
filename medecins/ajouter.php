<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = trim($_POST['nom']);
    $specialite = trim($_POST['specialite']);
    $email = trim($_POST['email']);
    $tel = trim($_POST['telephone']);
    $motdepasse = password_hash("passer123", PASSWORD_DEFAULT);

    if (!empty($nom) && !empty($specialite) && !empty($email) && !empty($tel)) {

        // Insertion dans utilisateurs
        $reqUser = "INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES (?, ?, ?, 'medecin')";
        $stmtUser = mysqli_prepare($conn, $reqUser);
        mysqli_stmt_bind_param($stmtUser, "sss", $nom, $email, $motdepasse);

        if (!mysqli_stmt_execute($stmtUser)) {
            $_SESSION['error'] = "Erreur : " . mysqli_error($conn);
            header('Location: ../index.php?page=medecins');
            exit();
        }

        $user_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmtUser);

        // Insertion dans medecins
        $reqMed = "INSERT INTO medecins (user_id, nom, specialite, email, telephone) VALUES (?, ?, ?, ?, ?)";
        $stmtMed = mysqli_prepare($conn, $reqMed);
        mysqli_stmt_bind_param($stmtMed, "issss", $user_id, $nom, $specialite, $email, $tel);

        if (mysqli_stmt_execute($stmtMed)) {
            $_SESSION['success'] = "Médecin ajouté avec succès.";
        } else {
            // Si medecin échoue, supprimer l'utilisateur créé
            $reqDel = "DELETE FROM utilisateurs WHERE id = ?";
            $stmtDel = mysqli_prepare($conn, $reqDel);
            mysqli_stmt_bind_param($stmtDel, "i", $user_id);
            mysqli_stmt_execute($stmtDel);
            $_SESSION['error'] = "Erreur lors de l'ajout du médecin.";
        }

        mysqli_stmt_close($stmtMed);
        mysqli_close($conn);
        header('Location: ../index.php?page=medecins');
        exit();

    } else {
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
        header('Location: ../index.php?page=medecins');
        exit();
    }
}
?>