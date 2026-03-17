<?php
require_once 'config/db.php';
$reqMed = "SELECT id , nom  FROM medecins";
$resultMed = mysqli_query($conn, $reqMed);
$reqPatient = "SELECT id , nom , prenom FROM patients";
$resultPatient = mysqli_query($conn, $reqPatient);
$filtre = isset($_GET['statut']) ? mysqli_real_escape_string($conn,$_GET['statut']) : '';
?>
<div class="main-rendez-vous">
    <?php if (isset($_SESSION['success'])) : ?>
        <div class="alert-sante success">
            <i class="bi bi-check-circle"></i>
            <?= $_SESSION['success'] ?>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])) : ?>   
        <div class="alert-sante error">
            <i class="bi bi-exclamation-circle"></i>
            <?= $_SESSION['error'] ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
    <div class="rdv-header">
            

            <div class="rdv-filtres-admin">
                <a href="index.php?page=rendezvous" class="filtre-btn-admin <?= $filtre === '' ? 'active' : '' ?>">Tous</a>
                <a href="index.php?page=rendezvous&statut=programmé" class="filtre-btn-admin <?= $filtre === 'programmé' ? 'active' : '' ?>">Programmés</a>
                <a href="index.php?page=rendezvous&statut=effectué" class="filtre-btn-admin <?= $filtre === 'effectué'  ? 'active' : '' ?>">Effectués</a>
                <a href="index.php?page=rendezvous&statut=annulé" class="filtre-btn-admin <?= $filtre === 'annulé'    ? 'active' : '' ?>">Annulés</a>
                <a href="index.php?page=rendezvous&statut=absent" class="filtre-btn-admin <?= $filtre === 'absent'    ? 'active' : '' ?>">Absents</a>
            </div>
        </div>
    <div class="">

        <div class="rendez-vous-semaines">
            <?php
            $page_courante = isset($_GET['p']) ? intval($_GET['p']) : 1;
            $par_page = 6;
            $offset = ($page_courante - 1) * $par_page;
            $reqRdv = "SELECT rdv.*, 
                m.nom as med_nom, 
                p.nom as pat_nom, p.prenom as pat_prenom
               FROM rendezvous rdv
               JOIN medecins m ON rdv.medecin_id = m.id
               JOIN patients p ON rdv.patient_id = p.id
               ";
               if($filtre !== ''){
                $reqRdv .= " WHERE statut = '$filtre'";
                $total = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM rendezvous WHERE statut = '$filtre'"))[0];
               }
               else{
                $total = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM rendezvous"))[0];
               }
               $reqRdv .= " ORDER BY rdv.date_rv DESC LIMIT $par_page OFFSET $offset";
            $resultRdv = mysqli_query($conn, $reqRdv);
            $nb_pages = ceil($total / $par_page);
            if (!$resultRdv) {
                die("Erreur : " . mysqli_error($conn));
            
            }
            $i = 1;
            while ($rdv = mysqli_fetch_assoc($resultRdv)) :
                $statusClass = match ($rdv['statut']) {
                    'effectué' => 'confirmed',
                    'annulé' => 'cancelled',
                    'absent' => 'absent',
                    default    => 'waiting'
                };
                $initiales = strtoupper(substr($rdv['med_nom'], 0, 2));
            ?> 
            <?php  
                       $aujourdhui = date('Y-m-d');
                       $estPasse = $rdv['date_rv'] < $aujourdhui;
                       $estProgramme = $rdv['statut'] === 'programmé';
                       ?>
                <div class="rdv-card <?= ($estPasse && $estProgramme) ? 'rdv-a-cloturer' : '' ?>">
                    
                    <div class="rdv-card-header">
                        <span class="rdv-card-title">Rendez-vous <?= $i++ ?></span>
                        <div class="">
                            <?php if ($estProgramme && !$estPasse):?>
                                
                                <a class="btn-action btn-modifier"
                                    href="rendezvous/annuler_rv.php?id=<?= $rdv['id'] ?>"
                                    style="text-decoration:none;">
                                    Annuler
                                </a>
                                <button class="btn-action btn-modifier btn-changer-statut" data-id="<?= $rdv['id'] ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <?php elseif($estProgramme && $estPasse): ?>
                                 <span class="badge-attente">⏳ En attente du médecin</span>
                            <?php endif; ?>

                        </div>

                    </div>
                   
                        <div class="rdv-status <?= $statusClass ?>">
                            <?= $estPasse && $estProgramme ? 'En attente du médecin' : htmlspecialchars($rdv['statut']) ?>
                        </div>
                    
                       
                      
                    <div class="rdv-medecin">

                        <div class="rdv-medecin-name">Dr. <?= htmlspecialchars($rdv['med_nom']) ?></div>
                    </div>

                    <div class="rdv-info"><span>Patient :</span><?= htmlspecialchars($rdv['pat_prenom'] . ' ' . $rdv['pat_nom']) ?></div>
                    <div class="rdv-info"><span>Motif :</span><?= htmlspecialchars($rdv['motif']) ?></div>
                    <div class="rdv-info"><span>Date :</span><?= date('d/m/Y H:i', strtotime($rdv['date_rv'] . ' ' . $rdv['heure_rv'])) ?></div>
                </div>
            <?php
            endwhile;?>
            <div class="pagination">
                        <?php 
                             $search_param = isset($_GET['statut']) ? '&statut=' . urlencode($_GET['statut']) : '';
                            for($i = 1; $i <= $nb_pages; $i++) : ?>
                            <a href="index.php?page=rendezvous&p=<?= $i ?>" 
                            class="filtre-btn <?= $i == $page_courante ? 'active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                  </div>
        <?php
            if(mysqli_num_rows($resultRdv) == 0) : ?>
                <div class="empty-state">
                    <i class="bi bi-calendar-x"></i>
                    <p>Aucun rendez-vous <?= $filtre ? '"' . htmlspecialchars($filtre) . '"' : '' ?></p>
                </div>
            <?php endif; ?>
                        
                    </div>


        <div class="rendez-vous-form">
            <form action="rendezvous/ajouter.php" method="POST">
                <label for="">Medecin</label>
                <select class="form-select" name="medecin" id="">
                    <option value="">Selectionner un medecin</option>
                    <?php
                    while ($row = mysqli_fetch_assoc($resultMed)) : ?>
                        <option value="<?= $row['id'] ?>">
                            Dr <?= $row['nom'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <label for="">Patient</label>
                <select class="form-select" name="patient" id="">
                    <option value="">Selectionner le patient</option>
                    <?php
                    while ($row = mysqli_fetch_assoc($resultPatient)) : ?>
                        <option value="<?= $row['id'] ?>">
                            <?= $row['prenom'] ?> <?= $row['nom'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <label for="">Date</label>
                <input class="form-control" type="date" name="date" placeholder="date du rendez-vous">
                <label for="">Heure</label>
                <input class="form-control" type="time" name="heure" placeholder="heure du rendez-vous">
                <label for="">Motif</label>
                <input class="form-control" type="text" name="motif" placeholder="motif du rendez-vous">
                <button type="submit" class="btn-primary-sante">Programmer</button>
            </form>
        </div>
    </div>
</div>
<!-- Modal pour modifier un rendez-vous -->
<div class="modal fade" id="modifierRendezvous" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <h1 class="modal-title fs-5">Modifier un rendez-vous</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <form action="rendezvous/modifier.php" method="POST">
            <div class="modal-body">
                <input type="hidden" id="rendezvous_id" name="id">
                <label for="">patient</label>
                <input type="hidden" name="patient_id" >
                <input type="text" class="form-control" name="patient"  readonly>
                <label for="">Medecin</label>
                <input type="hidden" name="medecin_id" >
                <input type="text" class="form-control" name="medecin" id="medecin" readonly>
                <label for="">Date</label>
                <input class="form-control" type="date" name="date" placeholder="date du rendez-vous" required>
                <label for="">Heure</label>
                <input class="form-control" type="time"  name="heure" placeholder="heure du rendez-vous" required>
                <label for="">Motif</label>
                <input class="form-control" type="text"  name="motif" placeholder="motif du rendez-vous" required>
                <button type="submit" class="btn-primary-sante">Modifier</button>
            </div>
        </form>
        </div>
    </div>
</div>
<script>
    document.querySelectorAll('.btn-changer-statut').forEach(btn => {
        btn.addEventListener("click", function() {
            let id = this.dataset.id;
            fetch("rendezvous/getRendezvous.php?id=" + id)
                .then(response => {
                    if (!response.ok) throw new Error("HTTP " + response.status);
                return response.json();
                })
                .then(data => {
                    // console.log("data reçu:", data);
                    document.getElementById("rendezvous_id").value = data.id
                    document.querySelector("#modifierRendezvous input[name='patient']").value = data.pat_prenom + " " + data.pat_nom;
                    document.querySelector("#modifierRendezvous input[name='patient_id']").value = data.patient_id;
                    document.querySelector("#modifierRendezvous input[name='medecin_id']").value = data.medecin_id;
                    document.querySelector("#modifierRendezvous input[name='medecin']").value = data.med_nom;
                    document.querySelector("#modifierRendezvous input[name='date']").value = data.date_rv;
                    document.querySelector("#modifierRendezvous input[name='heure']").value = data.heure_rv;
                    document.querySelector("#modifierRendezvous input[name='motif']").value = data.motif;
                    new bootstrap.Modal(document.getElementById("modifierRendezvous")).show();

                });
        });
    });
    setTimeout(() => {
    document.querySelectorAll('.alert-sante').forEach(el => el.remove());
}, 3000);
</script>