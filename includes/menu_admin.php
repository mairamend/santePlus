
<div class="sidebar">
    <nav class="sidebar-nav">
       
 
                <a href="./index.php?page=accueil" class="nav-item <?= $page == 'accueil' ? 'active bg-principal text-white rounded' : ''?>">
                   <i class="bi bi-grid-fill"></i>
                    <span>Tableau de bord</span>
                </a>
                <a href="./index.php?page=rendezvous" class="nav-item <?= $page == 'rendezvous' ? 'active bg-principal text-white rounded' : ''?>">
                    <i class="bi bi-calendar2-check-fill"></i>
                        <span>Rendez-vous</span>
                </a>
                <a href="./index.php?page=patients" class="nav-item <?= $page == 'patients' ? 'active bg-principal text-white rounded' : ''?>">
                    <i class="bi bi-people-fill"></i>    
                <span>Patients</span>
                </a>
            <a href="./index.php?page=medecins" class="nav-item <?= $page == 'medecins' ? 'active bg-principal text-white rounded' : ''?>">
                <i class="bi bi-person-badge-fill"></i>
                <span>Medecins</span>
            </a>
            
       
         <hr style="border-color: var(--bordure); margin: 0.5rem 1rem;">
        <a href="logout.php" class="nav-item danger">
            <i class="bi bi-box-arrow-right"></i>
            <span>Déconnexion</span>
        </a>
    </nav>
</div>
</header>
