<?php
session_start();
include('includes/config.php');
$page_title = "Accueil - FormaTrack";
include('includes/header.php');
?>

<!-- Hero Section -->
<div class="mb-5">
    <div class="hero-card" style="background: linear-gradient(135deg, rgba(37, 99, 235, 0.08) 0%, rgba(124, 58, 237, 0.08) 100%); border: 2px solid rgba(37, 99, 235, 0.2);">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-3" style="color: #1f2937;">
                        Bienvenue sur <span style="background: linear-gradient(135deg, #2563eb, #7c3aed); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">FormaTrack</span>
                    </h1>
                    <p class="fs-5 mb-4" style="color: #4b5563; line-height: 1.8;">
                        La plateforme complète de gestion des formations et du suivi des présences. 
                        Suivi en temps réel, rapports détaillés et interface intuitive pour une meilleure 
                        gestion pédagogique.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="<?php echo base_url('register.php'); ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-user-plus me-2"></i>S'inscrire
                        </a>
                        <a href="<?php echo base_url('login.php'); ?>" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center d-none d-lg-block">
                    <div style="font-size: 6rem;">📚</div>
                    <p style="color: #6b7280; font-size: 1.1rem; margin-top: 1rem;">
                        Système complet de gestion des formations
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Grid -->
<div class="mb-5">
    <h2 class="text-center mb-5" style="color: #1f2937; font-weight: 700; font-size: 2rem;">
        Nos Fonctionnalités
    </h2>
    <div class="row g-4">
        <!-- Apprenant Card -->
        <div class="col-md-4 col-sm-6">
            <div class="feature-card">
                <div class="feature-card-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h5>Apprenant</h5>
                <p class="mb-4">Accédez à votre dashboard personnel, consultez votre historique de présences et gérez votre profil.</p>
                <ul style="text-align: left; color: #6b7280; font-size: 0.9rem; list-style: none; padding: 0;">
                    <li><i class="fas fa-check me-2" style="color: #10b981;"></i>Dashboard personnel</li>
                    <li><i class="fas fa-check me-2" style="color: #10b981;"></i>Historique complet</li>
                    <li><i class="fas fa-check me-2" style="color: #10b981;"></i>Gestion du profil</li>
                </ul>
            </div>
        </div>

        <!-- Formateur Card -->
        <div class="col-md-4 col-sm-6">
            <div class="feature-card">
                <div class="feature-card-icon">
                    <i class="fas fa-chalkboard-user"></i>
                </div>
                <h5>Formateur</h5>
                <p class="mb-4">Gérez vos sessions, effectuez le pointage des présences et suivez la performance des apprenants.</p>
                <ul style="text-align: left; color: #6b7280; font-size: 0.9rem; list-style: none; padding: 0;">
                    <li><i class="fas fa-check me-2" style="color: #10b981;"></i>Gestion des sessions</li>
                    <li><i class="fas fa-check me-2" style="color: #10b981;"></i>Pointage présences</li>
                    <li><i class="fas fa-check me-2" style="color: #10b981;"></i>Suivi des apprenants</li>
                </ul>
            </div>
        </div>

        <!-- Admin Card -->
        <div class="col-md-4 col-sm-6">
            <div class="feature-card">
                <div class="feature-card-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h5>Administrateur</h5>
                <p class="mb-4">Contrôlez l'ensemble du système, gérez les utilisateurs, formations et consultez les rapports.</p>
                <ul style="text-align: left; color: #6b7280; font-size: 0.9rem; list-style: none; padding: 0;">
                    <li><i class="fas fa-check me-2" style="color: #10b981;"></i>Gestion complète</li>
                    <li><i class="fas fa-check me-2" style="color: #10b981;"></i>Rapports détaillés</li>
                    <li><i class="fas fa-check me-2" style="color: #10b981;"></i>Supervision totale</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Benefits Section -->
<div class="mb-5">
    <h2 class="text-center mb-5" style="color: #1f2937; font-weight: 700; font-size: 2rem;">
        Pourquoi choisir FormaTrack ?
    </h2>
    <div class="row g-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-card-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <div class="stat-card-label">Rapide et Simple</div>
                <p style="color: #6b7280; font-size: 0.9rem; margin-top: 0.5rem;">Interface intuitive et facile à utiliser</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-card-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-card-label">Suivi en Temps Réel</div>
                <p style="color: #6b7280; font-size: 0.9rem; margin-top: 0.5rem;">Données actualisées instantanément</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-card-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="stat-card-label">Responsive</div>
                <p style="color: #6b7280; font-size: 0.9rem; margin-top: 0.5rem;">Fonctionne sur tous les appareils</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-card-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="stat-card-label">Sécurisé</div>
                <p style="color: #6b7280; font-size: 0.9rem; margin-top: 0.5rem;">Données protégées et authentification</p>
            </div>
        </div>
    </div>
</div>

<script>
function chargerHeureServeur() {
    fetch('<?php echo base_url('api/server_time.php'); ?>')
        .then((response) => response.json())
        .then((data) => {
            console.log('Heure serveur:', data.server_time, data.timezone);
        })
        .catch(() => {
            console.log('Impossible de charger l\'heure du serveur.');
        });
}

chargerHeureServeur();
</script>

<?php include('includes/footer.php'); ?>

