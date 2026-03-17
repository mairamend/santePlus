<div class="sidebar">
    
    <nav class="sidebar-nav">
        <a href="index.php?page=accueil" class="nav-item <?= $page === 'accueil' ? 'active' : '' ?>">
            <i class="bi bi-grid-fill"></i>
            <span>Tableau de bord</span>
        </a>
        <a href="index.php?page=rendezvous" class="nav-item <?= $page === 'rendezvous' ? 'active' : '' ?>">
            <i class="bi bi-calendar2-check-fill"></i>
            <span>Mes Rendez-vous</span>
        </a>
        <!-- <a href="index.php?page=mon-profil" class="nav-item <?= $page === 'mon-profil' ? 'active' : '' ?>">
            <i class="bi bi-person-circle"></i>
            <span>Mon Profil</span>
        </a> -->
        <hr style="border-color: var(--bordure); margin: 0.5rem 1rem;">
        <a href="logout.php" class="nav-item danger">
            <i class="bi bi-box-arrow-right"></i>
            <span>Déconnexion</span>
        </a>
    </nav>
</div>
</header>