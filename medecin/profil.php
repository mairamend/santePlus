<?php
require_once 'config/db.php';
$medecin_id = $_SESSION['id'];

$stmt = mysqli_prepare($conn, "SELECT * FROM medecins WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $medecin_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$medecin = mysqli_fetch_assoc($result);
?>

<div class="dashboard">

    <?php if (isset($_SESSION['success'])) : ?>
        <div class="alert-sante success"><i class="bi bi-check-circle"></i> <?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])) : ?>
        <div class="alert-sante error"><i class="bi bi-exclamation-circle"></i> <?= $_SESSION['error'] ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <div class="dash-card" style="max-width:500px;">
        <div class="dash-card-header">
            <span class="dash-card-title"><i class="bi bi-person-fill"></i> Mon Profil</span>
        </div>
        <div class="dash-card-body">
            <div style="text-align:center; margin-bottom:1.5rem;">
                <div style="font-family:'Playfair Display',serif; font-size:1.1rem; margin-top:0.5rem;">
                    Dr. <?= htmlspecialchars($medecin['nom']) ?>
                </div>
            </div>

            <form action="medecin/modifierProfil.php" method="POST">
                <input type="hidden" name="user_id" value="<?= $medecin['user_id'] ?>">
                <input type="hidden" name="medecin_id" value="<?= $medecin['id'] ?>">
                <label class="form-label" style="font-size:.78rem;font-weight:600;text-transform:uppercase;color:var(--bordure2);">Nom</label>
                <input type="text" name="nom" class="form-control mb-3" value="<?= htmlspecialchars($medecin['nom']) ?>" required>

                <label class="form-label" style="font-size:.78rem;font-weight:600;text-transform:uppercase;color:var(--bordure2);">Prénom</label>
                <input type="text" name="email" class="form-control mb-3" value="<?= htmlspecialchars($medecin['email']) ?>" required>

                <label class="form-label" style="font-size:.78rem;font-weight:600;text-transform:uppercase;color:var(--bordure2);">Téléphone</label>
                <input type="tel" name="telephone" class="form-control mb-3" value="<?= htmlspecialchars($medecin['telephone']) ?>">

                <label class="form-label" style="font-size:.78rem;font-weight:600;text-transform:uppercase;color:var(--bordure2);">Spécialité</label>
                <input type="text" name="specialite" class="form-control mb-3" value="<?= htmlspecialchars($medecin['specialite'] ?? '') ?>">

                <hr style="border-color:var(--bordure); margin: 1rem 0;">

                <label class="form-label" style="font-size:.78rem;font-weight:600;text-transform:uppercase;color:var(--bordure2);">
                    Nouveau mot de passe <span style="font-weight:400;">(Renseigner un nouveau mot de passe si vous n'aviez pas changé)</span>
                </label>
                <input type="password" name="password" class="form-control mb-3" placeholder="••••••••" required>

                <button type="submit" class="btn-primary-sante" style="width:100%;">
                    <i class="bi bi-save"></i> Enregistrer
                </button>
            </form>
        </div>
    </div>
</div>
