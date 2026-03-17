<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="./assets/css/styles.css">
    
</head>
<body>
    <div class="container">
        <?php if (isset($_SESSION['error'])) : ?>
            <div class="alert-sante error">
                <i class="bi bi-exclamation-circle"></i>
                <?= $_SESSION['error'] ?>
            </div>
        <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        <div class="welcome-text">
            <h1>Bienvenue</h1>
            <p>Connectez-vous à votre compte</p>
        </div>
        <form action="./traitements/login.php" method="POST" >
            <div class="form-group">
                <label class="form-label" for="mail">Email</label>
                <input class="form-control"
                        id="mail"
                        type="email" 
                        name="email"
                        placeholder="votre@email.com"
                        required>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Mot de passe</label>
                <input type="password"
                         class="form-control"
                         id="password" 
                         name="mot_de_passe"
                         placeholder="........"
                         required>
            </div>
            
            <button type="submit" class="btn-submit" >Se Connecter</button>
        </form>
    </div>
</body>
</html>