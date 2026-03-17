 <?php
    require_once 'config/db.php';
    // pour la pagination
    $page_courante = isset($_GET['p']) ? intval($_GET['p']) : 1;
    $par_page = 5;
    $offset = ($page_courante - 1) * $par_page;
    $req = "SELECT * FROM patients ";
    
   
    if (isset($_GET['search']) && $_GET['search'] !== '') {
        $search = mysqli_real_escape_string($conn, "%" . $_GET['search'] . "%");
        $req .= " WHERE nom LIKE '$search' OR prenom LIKE '$search' OR telephone LIKE '$search' ORDER BY nom ASC";
        $total = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM patients WHERE nom LIKE '$search' OR prenom LIKE '$search' OR telephone LIKE '$search'"))[0];
    }
    else{
        $total = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM patients"))[0];
    }
    $req .= "  LIMIT $par_page OFFSET $offset";
    $result = mysqli_query($conn, $req);
     $nb_pages = ceil($total / $par_page);
    ?>
 <!-- Main layout -->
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
 <div class="main-layout">

     <!-- ── Liste des patients ── -->
     <div class="card-section">
         <div class="section-header">
             <span class="section-title"><i class="bi bi-people-fill"></i> Liste des Patients</span>
             <span class="patient-count" id="countBadge"><?= mysqli_num_rows($result) ?> patients</span>
         </div>
         <div class="search-bar ">
             <form action="index.php" method="GET" class="d-flex gap-2">
                 <input type="hidden" name="page" value="patients">
                 <div class="search-wrap">
                     <i class="bi bi-search"></i>
                     <input class="form-control"
                         type="text" name="search"
                         value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                         placeholder="Rechercher un patient..." />

                 </div>
                 <button type="submit" class="btn-action btn-voir">
                     <i class="bi bi-search"></i>
                 </button>
             </form>
         </div>
         <div style="overflow-x:auto;">
             <?php if (mysqli_num_rows($result) == 0) : ?>
                 <div class="empty-state">
                     <i class="bi bi-calendar-x"></i>
                     <p>Aucun Patient</p>
                 </div>
             <?php else : ?>
                 <table class="patient-table" id="patientTable">
                     <thead>
                         <tr>
                             <th>Patient</th>
                             <th>Âge</th>
                             <th>Téléphone</th>
                             <th>Adresse</th>
                             <th>Actions</th>
                         </tr>
                     </thead>
                     <tbody>
                         <?php
                            while ($row = mysqli_fetch_assoc($result)) :
                                $initiales = strtoupper(substr($row['prenom'], 0, 1) . substr($row['nom'], 0, 1));
                                $aujourdhui = new DateTime();
                                $anniversaire = new DateTime($row['date_naissance']);
                                $patient_age = $aujourdhui->diff($anniversaire)->y;

                            ?>
                             <tr>
                                 <td>
                                     <div class="patient-name-cell">
                                         <div class="patient-avatar"><?= $initiales ?></div>
                                         <div>
                                             <div class="patient-name"><?= $row['prenom'] ?> <?= $row['nom'] ?></div>

                                         </div>
                                     </div>
                                 </td>
                                 <td><?= $patient_age ?> ans</td>
                                 <td><?= $row['telephone'] ?></td>
                                 <td><?= $row['adresse'] ?></td>

                                 <td>
                                     <div class="actions-cell">
                                         <a href="index.php?page=historique_patient&id=<?= $row['id'] ?>"
                                             class="btn-action " style="text-decoration: none;">
                                             <i class="bi bi-clock-history"></i> Historique
                                         </a>
                                         <button class="btn-action btn-modifier modifier" data-id="<?= $row['id'] ?>"><i class="bi bi-pencil"></i> </button>
                                         <form action="patients/suprimer.php" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer ce médecin ?');">
                                             <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                             <button class="btn-action btn-supprimer"><i class="bi bi-trash"></i></button>
                                         </form>

                                     </div>
                                 </td>
                             </tr>
                         <?php endwhile; ?>
                     </tbody>
                     
                 </table>
                 <div class="pagination">
                        <?php 
                             $search_param = isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '';
                            for($i = 1; $i <= $nb_pages; $i++) : ?>
                            <a href="index.php?page=patients&p=<?= $i ?>" 
                            class="filtre-btn <?= $i == $page_courante ? 'active' : '' ?>">
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>
                  </div>
             <?php endif; ?>
         </div>
     </div>

     <!-- ── Formulaire ── -->
     <div class="card-section form-section">
         <div class="section-header">
             <span class="section-title"><i class="bi bi-person-plus-fill"></i> Nouveau Patient</span>
         </div>
         <div class="form-body">
             <form action="patients/ajouter.php" method="POST">

                 <input class="form-control mb-3" type="text" name="nom" placeholder="Nom de famille" required />


                 <input class="form-control mb-3 " type="text" name="prenom" placeholder="Prénom" required />


                 <input class="form-control mb-3" name="date_naissance" type="date" required />


                 <input class="form-control mb-3" type="tel" name="telephone" placeholder="+221 77 000 00 00" required />
                 <input type="text" class="form-control mb-3" name="adresse" placeholder="Adresse" required>

                 <hr class="form-divider" />
                 <button class="btn-submit" type="submit">
                     <i class="bi bi-plus-circle"></i> Ajouter le patient
                 </button>
             </form>
         </div>
     </div>

 </div>

 <div class="modal fade" id="modifierPatient" tabindex="-1">
     <div class="modal-dialog">
         <div class="modal-content">

             <div class="modal-header">
                 <h1 class="modal-title fs-5">Modifier un Patient</h1>
                 <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
             </div>

             <form action="patients/modifier.php" method="POST">
                 <div class="modal-body">
                     <input type="hidden" name="id" id="patient_id">
                     <input type="text" name="nom" class="form-control mb-3" required>
                     <input class="form-control mb-3 " type="text" name="prenom" required />

                     <input class="form-control mb-3" name="date_naissance" type="date" required />

                     <input class="form-control mb-3" type="tel" name="telephone" required />
                     <input type="text" class="form-control mb-3" name="adresse" required>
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
     document.querySelectorAll(".modifier").forEach(btn => {
         btn.addEventListener("click", function() {
             let id = this.dataset.id;

             // Appel AJAX vers PHP pour récupérer les infos du médecin
             fetch("patients/getPatient.php?id=" + id)
                 .then(response => response.json())
                 .then(data => {
                     // Remplir les champs du modal
                     document.getElementById("patient_id").value = data.id;
                     document.querySelector("#modifierPatient input[name='nom']").value = data.nom;
                     document.querySelector("#modifierPatient input[name='prenom']").value = data.prenom;
                     document.querySelector("#modifierPatient input[name='telephone']").value = data.telephone;
                     document.querySelector("#modifierPatient input[name='date_naissance']").value = data.date_naissance;
                     document.querySelector("#modifierPatient input[name='adresse']").value = data.adresse;

                     // Ouvrir le modal (au cas où)
                     new bootstrap.Modal(document.getElementById('modifierPatient')).show();
                 })
                 .catch(err => console.error("Erreur fetch:", err));
         });
     });
     setTimeout(() => {
         document.querySelectorAll('.alert-sante').forEach(el => el.remove());
     }, 3000);
 </script>