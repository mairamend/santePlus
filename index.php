<?php

session_start();
if(!isset($_SESSION['id'])){
    header('Location: login.php ');
}
$page = isset($_GET['page']) ? $_GET['page'] : 'accueil';
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet"/>

    <link rel="stylesheet" href="./assets/css/styles.css">
    <link rel="stylesheet" href="./assets/css/medecin.css">
    
</head>
<body>
<?php 
include './includes/header.php';
if($role === 'admin'){
    
     include './includes/menu_admin.php';
 }else
 {
    include './includes/menu_medecin.php';
 }
?>
<div class="<?= $role === 'medecin' ? 'medecin-content' : 'main-content' ?>">
    <?php 
   
    if($role === 'admin'){
    if($page == 'accueil'){
        include 'dashboard.php';
    }
    elseif($page == 'medecins'){
        include './medecins/liste.php';
    }
    elseif($page == 'patients'){
        include './patients/liste.php';
    }
    elseif($page == 'historique_patient'){
        include './patients/historique_patient.php';
    }
    elseif($page == 'rendezvous'){
        include './rendezvous/liste.php';
    }
    else{
        echo " Page introuvable";
    }
    }elseif($role === 'medecin'){
        if($page === 'accueil') include 'medecin/dashboard.php';
        elseif($page === 'rendezvous') include './medecin/mes_rendezvous.php';
       
        else echo "Page introuvable";
    }
     ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
