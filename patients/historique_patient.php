<?php
require_once 'config/db.php';
$patient_id = intval($_GET['id']);

// Infos du patient
$reqPatient = "SELECT * FROM patients WHERE id = ?";
$stmt = mysqli_prepare($conn, $reqPatient);
mysqli_stmt_bind_param($stmt, "i", $patient_id);
mysqli_stmt_execute($stmt);
$patient = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Historique des RDV
$reqRdv = "SELECT rdv.*, m.nom as med_nom, m.specialite
           FROM rendezvous rdv
           JOIN medecins m ON rdv.medecin_id = m.id
           WHERE rdv.patient_id = ?
           ORDER BY rdv.date_rv DESC, rdv.heure_rv DESC";
$stmt2 = mysqli_prepare($conn, $reqRdv);
mysqli_stmt_bind_param($stmt2, "i", $patient_id);
mysqli_stmt_execute($stmt2);
$result = mysqli_stmt_get_result($stmt2);
?>

<div class="dash-card">
    <div class="dash-header">
        <span class="dash-card-title">
            <i class="bi bi-clock-history"></i> 
            Historique de <?= htmlspecialchars($patient['prenom'] . ' ' . $patient['nom']) ?>
        </span>
        <a href="index.php?page=patients" class="btn-action" style="text-decoration: none;">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <div class="dash-card-body" style="padding:0">
        <?php if (mysqli_num_rows($result) == 0) : ?>
            <div class="empty-state" style="padding:2rem">
                <i class="bi bi-calendar-x"></i>
                <p>Aucun rendez-vous trouvé pour ce patient</p>
            </div>
        <?php else : ?>
            <table class="dash-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Médecin</th>
                        <th>Spécialité</th>
                        <th>Motif</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($rdv = mysqli_fetch_assoc($result)) :
                        $statusClass = match($rdv['statut']) {
                            'effectué' => 'confirmed',
                            'annulé'   => 'cancelled',
                            'absent'   => 'absent',
                            default    => 'waiting'
                        };
                    ?>
                    <tr>
                        <td><?= date('d/m/Y', strtotime($rdv['date_rv'])) ?></td>
                        <td><?= date('H:i', strtotime($rdv['heure_rv'])) ?></td>
                        <td>Dr. <?= htmlspecialchars($rdv['med_nom']) ?></td>
                        <td><?= htmlspecialchars($rdv['specialite']) ?></td>
                        <td><?= htmlspecialchars($rdv['motif']) ?></td>
                        <td>
                            <span class="status-badge <?= $statusClass ?>">
                                <?= htmlspecialchars($rdv['statut']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>