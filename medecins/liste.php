<?php
    require_once 'config/db.php';
    $req = "SELECT DISTINCT specialite FROM medecins";
    $result = mysqli_query($conn,$req);
?>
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
<div class="container-medecins">
   
    <h4 class="mb-3 fw-bold ">Listes des medecins</h4>

    <div class="row">
        <!-- LISTE DES MEDECINS -->

        <div class="col-md-8">
            <div class="d-flex align-items-center justify-content-between flex-grow-1 w-100 mb-4">
                <form action="" method="GET" class="d-flex gap-3 mb-0 ">
                    <input type="hidden" name="page" value="medecins">
                    <label  for="specialite" style="font-weight:600;">Filtrer par spécialité :</label>
                    <div class="">
                        
                        <select class="form-select form-select-sm" name="specialite" id="specialite">
                            <option value="">Toutes les spécialités</option>
                        <?php
                            while($row = mysqli_fetch_assoc($result)) : ?>
                            <option value="<?= $row['specialite'] ?>"
                            <?php if(isset($_GET['specialite']) && $_GET['specialite']== $row['specialite'])
                                echo 'selected';
                            ?> >
                            <?=  $row['specialite'] ?>
                            </option>
                        <?php endwhile;?>
                        </select>
                    </div>
                    <button class="btn-edit" type="submit">Filtrer</button>
                   
                </form>
            </div>

            <div class="grid">
                <?php 
                $page_courante = isset($_GET['p']) ? intval($_GET['p']) : 1;
                $par_page = 6;
                $offset = ($page_courante - 1) * $par_page;
                $req = "SELECT * FROM medecins";
                if(isset($_GET['specialite']) && $_GET['specialite'] !== ""){
                    $specialite = mysqli_real_escape_string($conn,$_GET['specialite']);
                    $req .= " WHERE specialite = '$specialite'";
                    $total = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM medecins WHERE specialite = '$specialite'"))[0];
                }
                else{
                    $total = mysqli_fetch_row(mysqli_query($conn,"SELECT COUNT(*) FROM medecins"))[0];
                }
                $req .= " LIMIT $par_page OFFSET $offset";
                $result = mysqli_query($conn,$req);
                $nb_pages = ceil($total / $par_page);
                if (mysqli_num_rows($result) > 0):

                    while($medecin = mysqli_fetch_assoc($result)): 
                 
                    ?>
                        
                        <div class="staff-card">
                            
                                <div class="rdv-medecin-avatar">Dr</div>
                           
                            <div class="card-content">
                                <div class="card-top">
                                    <div class="card-specialty"><?= $medecin['specialite'] ?></div>
                                    
                                </div>

                                <div class="card-name"> <?= $medecin['nom'] ?></div>

                                <div class="card-footer">
                                    <div class="contact-info">
                                        <span><?= $medecin['email'] ?></span>
                                    </div>
                                    <div class="contact-info">
                                        <span><?= $medecin['telephone'] ?></span>
                                    </div>

                                    <div class="d-flex gap-3">
                                        <!-- boutons modifier -->
                                        <button class="btn-modifier btn-action" data-id="<?= $medecin['id'] ?>">Modifier</button>
                                        <!-- bouton supprimer -->
                                        <form action="medecins/supprimer.php" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce médecin ?');">
                                            <input type="hidden" name="id" value="<?= $medecin['id'] ?>">
                                            <button type="submit" class="btn-supprimer btn-action">Supprimer</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                <?php endwhile; ?>
                <div class="pagination">
                        <?php 
                             $search_param = isset($_GET['specialite']) ? '&specialite=' . urlencode($_GET['specialite']) : '';
                            for($i = 1; $i <= $nb_pages; $i++) : ?>
                            <a href="index.php?page=medecins&p=<?= $i ?>" 
                            class="filtre-btn <?= $i == $page_courante ? 'active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                  </div>
            <?php else: ?>
                
                         <div class="empty-state">
                        <i class="bi bi-calendar-x"></i>
                        <p>Aucun Medecin</p>
                    </div>
             
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5 class="mb-3 fw-bold">Ajouter un médecin</h5>

                <form action="medecins/ajouter.php" method="POST">
                    <label for="" class="form-label">Nom complet</label>
                    <input type="text" name="nom" placeholder="Nom complet" class="form-control mb-2" required>
                    <label for="" class="form-label">Spécialité</label>
                    <input type="text" name="specialite" placeholder="Spécialité" class="form-control mb-2" required>
                    <label for="" class="form-label">Email</label>
                    <input type="email" name="email" placeholder="Email" class="form-control mb-2" required>
                    <label for="" class="form-label">Téléphone</label>
                    <input type="text" name="telephone" placeholder="Téléphone" class="form-control mb-3" required>

                    <button type="submit" class=" btn-submit-ajouter w-100">Ajouter</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal modifier medecin -->
<div class="modal fade" id="modifierMedecin" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h1 class="modal-title fs-5">Modifier un médecin</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="medecins/modifier.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="medecin_id">
                    <input type="text" name="nom" class="form-control mb-2" required>
                    <input type="text" name="specialite"class="form-control mb-2" required>
                    <input type="email" name="email"class="form-control mb-2" required>
                    <input type="text" name="telephone" class="form-control mb-3" required>
                    <input type="hidden" name="user_id" id="user_id">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn-primary-sante">Enregistrer</button>
                </div>
            </form>

        </div>
    </div>
</div>
<script>
document.querySelectorAll(".btn-modifier").forEach(btn => {
    btn.addEventListener("click", function() {
        let id = this.dataset.id;

        // Appel AJAX vers PHP pour récupérer les infos du médecin
        fetch("medecins/getMedecin.php?id=" + id)
            .then(response => response.json())
            .then(data => {
                // Remplir les champs du modal
                document.getElementById("medecin_id").value = data.id;
                document.querySelector("#modifierMedecin input[name='nom']").value = data.nom;
                document.querySelector("#modifierMedecin input[name='specialite']").value = data.specialite;
                document.querySelector("#modifierMedecin input[name='email']").value = data.email;
                document.querySelector("#modifierMedecin input[name='telephone']").value = data.telephone;
                document.querySelector("#modifierMedecin input[name='user_id']").value = data.user_id;

                // Ouvrir le modal (au cas où)
                new bootstrap.Modal(document.getElementById('modifierMedecin')).show();
            });
    });
});
setTimeout(() => {
    document.querySelectorAll('.alert-sante').forEach(el => el.remove());
}, 3000);
</script>

