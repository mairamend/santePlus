<?php
require_once 'config/db.php';


$nbPatients  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM patients"))[0];
$nbMedecins  = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM medecins"))[0];
$nbRdvJour   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM rendezvous WHERE date_rv = CURDATE()"))[0];
$nbRdvAttente= mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM rendezvous WHERE statut = 'programmé'"))[0];

$reqRdvJour = "SELECT rdv.*, m.nom as med_nom, p.nom as pat_nom, p.prenom as pat_prenom
               FROM rendezvous rdv
               JOIN medecins m ON rdv.medecin_id = m.id
               JOIN patients p ON rdv.patient_id = p.id
               WHERE rdv.date_rv = CURDATE()
               ORDER BY rdv.heure_rv ASC";
$resultRdvJour = mysqli_query($conn, $reqRdvJour);


$reqDerniersPatients = "SELECT * FROM patients ORDER BY id DESC LIMIT 5";
$resultDerniersPatients = mysqli_query($conn, $reqDerniersPatients);

?>

<div class="dashboard">

   
    <div class="stats-grid">
        <div class="stat-card" style="--accent: var(--primary);">
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            <div class="stat-info">
                <div class="stat-value"><?= $nbPatients ?></div>
                <div class="stat-label">Patients</div>
            </div>
            <a href="index.php?page=patients" class="stat-link">Voir tout <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="stat-card" style="--accent: var(--staff-badge);">
            <div class="stat-icon" style="color: var(--staff-badge);"><i class="bi bi-person-badge-fill"></i></div>
            <div class="stat-info">
                <div class="stat-value"><?= $nbMedecins ?></div>
                <div class="stat-label">Médecins</div>
            </div>
            <a href="index.php?page=medecins" class="stat-link">Voir tout <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="stat-card" style="--accent: #5b8dee;">
            <div class="stat-icon" style="color: #5b8dee;"><i class="bi bi-calendar-check-fill"></i></div>
            <div class="stat-info">
                <div class="stat-value"><?= $nbRdvJour ?></div>
                <div class="stat-label">Rendez-vous aujourd'hui</div>
            </div>
            <a href="index.php?page=rendezvous" class="stat-link">Voir tout <i class="bi bi-arrow-right"></i></a>
        </div>

        <div class="stat-card" style="--accent: #e05c5c;">
            <div class="stat-icon" style="color: #e05c5c;"><i class="bi bi-clock-history"></i></div>
            <div class="stat-info">
                <div class="stat-value"><?= $nbRdvAttente ?></div>
                <div class="stat-label">En attente</div>
            </div>
            <a href="index.php?page=rendezvous" class="stat-link">Voir tout <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <!-- ── Ligne principale ── -->
    <div class="dashboard-main">

        <!-- Rendez-vous du jour -->
        <div class="dash-card large">
            <div class="dash-card-header">
                <span class="dash-card-title"><i class="bi bi-calendar2-day"></i> Rendez-vous du jour</span>
                <span class="patient-count"><?= $nbRdvJour ?></span>
            </div>
            <div class="dash-card-body">
                <?php if (mysqli_num_rows($resultRdvJour) == 0) : ?>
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
                                <th>Médecin</th>
                                <th>Motif</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($rdv = mysqli_fetch_assoc($resultRdvJour)) :
                                $statusClass = match($rdv['statut']) {
                                    'effectué'  => 'confirmed',
                                    'annulé'    => 'cancelled',
                                    'absent'    => 'absent',
                                    default     => 'waiting'
                                };
                            ?>
                            <tr>
                                <td><strong><?= date('H:i', strtotime($rdv['heure_rv'])) ?></strong></td>
                                <td><?= htmlspecialchars($rdv['pat_prenom'] . ' ' . $rdv['pat_nom']) ?></td>
                                <td>Dr. <?= htmlspecialchars($rdv['med_nom']) ?></td>
                                <td><?= htmlspecialchars($rdv['motif']) ?></td>
                                <td><span class="status-badge <?= $statusClass ?>"><?= htmlspecialchars($rdv['statut']) ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>

        <!-- Derniers patients -->
        <div class="dash-card">
            <div class="dash-card-header">
                <span class="dash-card-title"><i class="bi bi-person-plus"></i> Derniers patients</span>
            </div>
            <div class="dash-card-body">
                <?php while ($p = mysqli_fetch_assoc($resultDerniersPatients)) :
                    $initiales = strtoupper(substr($p['prenom'], 0, 1) . substr($p['nom'], 0, 1));
                    $aujourdhui = new DateTime();
                    $naissance  = new DateTime($p['date_naissance']);
                    $age = $aujourdhui->diff($naissance)->y;
                ?>
                <div class="patient-row">
                    <div class="patient-avatar"><?= $initiales ?></div>
                    <div class="patient-row-info">
                        <div class="patient-name"><?= htmlspecialchars($p['prenom'] . ' ' . $p['nom']) ?></div>
                        <div class="patient-id"><?= $age ?> ans &bull; <?= htmlspecialchars($p['telephone']) ?></div>
                    </div>
                    <a href="index.php?page=patients" class="patient-row-link"><i class="bi bi-chevron-right"></i></a>
                </div>
                <?php endwhile; ?>
            </div>
        </div>

    </div>

    <!-- <div class="dash-card graph-card">
        <div class="dash-card-header">
            <span class="dash-card-title"><i class="bi bi-bar-chart-fill"></i> Rendez-vous — 7 derniers jours</span>
        </div>
        <div class="dash-card-body">
            <canvas id="rdvChart" height="80"></canvas>
        </div>
    </div> -->

</div>

