<?php
require_once 'config/db.php';
$medecin_id = $_SESSION['id'];

// Stats
$nbRdvEffectue    = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM rendezvous WHERE medecin_id = $medecin_id  AND MONTH(date_rv) = MONTH(CURDATE()) AND YEAR(date_rv) = YEAR(CURDATE()) AND statut = 'effectué' "))[0];
$nbRdvAbsent = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM rendezvous WHERE medecin_id = $medecin_id AND   MONTH(date_rv) = MONTH(CURDATE()) AND YEAR(date_rv) = YEAR(CURDATE()) AND statut = 'absent'"))[0];
$nbRdvTotal   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM rendezvous WHERE medecin_id = $medecin_id"))[0];
$nbPatients   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(DISTINCT patient_id) FROM rendezvous WHERE medecin_id = $medecin_id"))[0];

// Prochains rdv du jour
$reqRdv = "SELECT rdv.*, p.nom as pat_nom, p.prenom as pat_prenom
           FROM rendezvous rdv
           JOIN patients p ON rdv.patient_id = p.id
           WHERE rdv.medecin_id = $medecin_id AND rdv.date_rv = CURDATE()
           ORDER BY rdv.heure_rv ASC";
$resultRdv = mysqli_query($conn, $reqRdv);
?>

<div class="dashboard">

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card" style="--accent: var(--primary);">
            <div class="stat-icon"><i class="bi bi-calendar-check-fill"></i></div>
            <div class="stat-info">
                <div class="stat-value"><?= $nbRdvEffectue ?></div>
                <div class="stat-label">Rendez-vous Effectué de ce moi ci</div>
            </div>
            <a href="index.php?page=rendezvous&statut=effectué" class="stat-link">Voir <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="stat-card" style="--accent: var(--staff-badge);">
            <div class="stat-icon" style="color:var(--staff-badge);"><i class="bi bi-clock-history"></i></div>
            <div class="stat-info">
                <div class="stat-value"><?= $nbRdvAbsent ?></div>
                <div class="stat-label">Absent</div>
            </div>
            <a href="index.php?page=rendezvous&statut=absent" class="stat-link">Voir <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="stat-card" style="--accent: #5b8dee;">
            <div class="stat-icon" style="color:#5b8dee;"><i class="bi bi-calendar2-week-fill"></i></div>
            <div class="stat-info">
                <div class="stat-value"><?= $nbRdvTotal ?></div>
                <div class="stat-label">Total rendez-vous</div>
            </div>
            <a href="index.php?page=rendezvous" class="stat-link">Voir <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="stat-card" style="--accent: #2ecc71;">
            <div class="stat-icon" style="color:#2ecc71;"><i class="bi bi-people-fill"></i></div>
            <div class="stat-info">
                <div class="stat-value"><?= $nbPatients ?></div>
                <div class="stat-label">Patients suivis</div>
            </div>
            <a href="index.php?page=rendezvousAbsent" class="stat-link">Voir <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <!-- Rdv du jour -->
    <div class="dash-card">
        <div class="dash-card-header">
            <span class="dash-card-title"><i class="bi bi-calendar2-day"></i> Mes rendez-vous du jour</span>
            
        </div>
        <div class="dash-card-body">
            <?php if (mysqli_num_rows($resultRdv) == 0) : ?>
                <div class="empty-state">
                    <i class="bi bi-calendar-x"></i>
                    <p>Aucun rendez-vous aujourd'hui</p>
                </div>
            <?php else : ?>
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Heure</th>
                            <th>Patient</th>
                            <th>Motif</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($rdv = mysqli_fetch_assoc($resultRdv)) :
                            $statusClass = match ($rdv['statut']) {
                                'effectué'  => 'confirmed',
                                'annulé'    => 'cancelled',
                                'absent'    => 'absent',
                                default     => 'waiting'
                            };
                            $dateHeureRdv = new DateTime($rdv['date_rv'] . ' ' . $rdv['heure_rv']);
                            $maintenant = new DateTime();

                            // Calculer la différence en minutes
                            $diff = $maintenant->getTimestamp() - $dateHeureRdv->getTimestamp();
                            $diffMinutes = $diff / 60;

                            $peutCloturer = $diffMinutes >= 30;
                        ?>
                            <tr>
                                <td><strong><?= date('H:i', strtotime($rdv['heure_rv'])) ?></strong></td>
                                <td><?= htmlspecialchars($rdv['pat_prenom'] . ' ' . $rdv['pat_nom']) ?></td>
                                <td><?= htmlspecialchars($rdv['motif']) ?></td>
                                <td><span class="status-badge <?= $statusClass ?>"><?= htmlspecialchars($rdv['statut']) ?></span></td>
                                <td>
                                    <?php if ($rdv['statut'] === 'programmé') :
                                        if ($peutCloturer) : ?>
                                            <a class="btn-action btn-modifier"
                                                href="medecin/cloturer_rdv.php?id=<?= $rdv['id'] ?>&statut=effectué"
                                                style="text-decoration:none">
                                                Effectué
                                            </a>
                                            <a class="btn-action btn-absent"
                                                href="medecin/cloturer_rdv.php?id=<?= $rdv['id'] ?>&statut=absent"
                                                style="text-decoration:none">
                                                Absent
                                            </a>
                                        <?php else : ?>
                                            <span style="color:gray; font-size:0.8rem">
                                                ⏳ RDV pas encore passé
                                            </span>
                                        <?php endif ?>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

</div>