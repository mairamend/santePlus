<?php
require_once 'config/db.php';
$medecin_id = $_SESSION['id'];
$filtre = isset($_GET['statut']) ? $_GET['statut'] : '';
$req = "SELECT rdv.*, p.nom as pat_nom, p.prenom as pat_prenom
        FROM rendezvous rdv
        JOIN patients p ON rdv.patient_id = p.id 
        WHERE rdv.medecin_id = $medecin_id";
if (!empty($filtre)) {
    $filtre_safe = mysqli_real_escape_string($conn, $filtre);
    $req .= " AND rdv.statut = '$filtre_safe'";
}
$req .= " ORDER BY rdv.date_rv DESC, rdv.heure_rv ASC";
$result = mysqli_query($conn, $req);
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
    <div class="dash-card">
        <div class="dash-header">
            <span class="dash-card-title"><i class="bi bi-calendar2-week-fill"></i> Mes Rendez-vous</span>

            <div class="rdv-filtres">
                <a href="index.php?page=rendezvous" class="filtre-btn <?= $filtre === '' ? 'active' : '' ?>">Tous</a>
                <a href="index.php?page=rendezvous&statut=programmé" class="filtre-btn <?= $filtre === 'programmé' ? 'active' : '' ?>">Programmés</a>
                <a href="index.php?page=rendezvous&statut=effectué" class="filtre-btn <?= $filtre === 'effectué'  ? 'active' : '' ?>">Effectués</a>
                <a href="index.php?page=rendezvous&statut=annulé" class="filtre-btn <?= $filtre === 'annulé'    ? 'active' : '' ?>">Annulés</a>
                <a href="index.php?page=rendezvous&statut=absent" class="filtre-btn <?= $filtre === 'absent'    ? 'active' : '' ?>">Absents</a>
            </div>
        </div>
        <div class="dash-card-body" style="padding: 0;">
            <?php if (mysqli_num_rows($result) == 0): ?>
                <div class="empty-state" style="padding:2rem;">
                    <i class="bi bi-calendar-x"></i>
                    <p>Aucun rendez-vous trouvé</p>
                </div>
            <?php else : ?>
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Patient</th>
                            <th>Motif</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($rdv = mysqli_fetch_assoc($result)):
                            $statusClass = match ($rdv['statut']) {
                                'effectué' => 'confirmed',
                                'annulé' => 'cancelled',
                                'absent'   => 'absent',
                                default  => 'waiting'
                            };
                            $dateHeureRdv = new DateTime($rdv['date_rv'] . ' ' . $rdv['heure_rv']);
                            $maintenant = new DateTime();

                            // Calculer la différence en minutes
                            $diff = $maintenant->getTimestamp() - $dateHeureRdv->getTimestamp();
                            $diffMinutes = $diff / 60;

                            $peutCloturer = $diffMinutes >= 30;
                        ?>
                            <tr>
                                <td><?= date('d/m/y', strtotime($rdv['date_rv'])) ?></td>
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
<script>
    setTimeout(() => {
        document.querySelectorAll('.alert-sante').forEach(el => el.remove());
    }, 3000);
</script>