<?php
$idowner = $_SESSION['idowner'];
?>

<div class="sidebar">

    <!-- DASHBOARD -->
    <div class="sidebar-section">
        <div class="sidebar-label">Tableau de bord</div>
        <a href="dashboard.php" <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'class="active"' : ''; ?>>
            Vue d'ensemble
        </a>
        <a href="statistiques.php" <?php echo basename($_SERVER['PHP_SELF']) == 'statistiques.php' ? 'class="active"' : ''; ?>>
            Statistiques
        </a>
        <a href="consultation.php" <?php echo basename($_SERVER['PHP_SELF']) == 'consultation.php' ? 'class="active"' : ''; ?>>
            Consultation
        </a>
    </div>

    <!-- STEP 1 - SETUP -->
    <div class="sidebar-section">
        <div class="sidebar-label">1. Configuration</div>
        <a href="agences.php" <?php echo basename($_SERVER['PHP_SELF']) == 'agences.php' ? 'class="active"' : ''; ?>>
            Agences
        </a>
        <a href="employes.php" <?php echo basename($_SERVER['PHP_SELF']) == 'employes.php' ? 'class="active"' : ''; ?>>
            Employés
        </a>
        <a href="services.php" <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'class="active"' : ''; ?>>
            Services
        </a>
        <a href="produits.php" <?php echo basename($_SERVER['PHP_SELF']) == 'produits.php' ? 'class="active"' : ''; ?>>
            Produits
            <?php
            $stockBadge = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM produit WHERE quantite <= seuilalerte AND idowner = $idowner"));
            if($stockBadge['total'] > 0):
            ?>
            <span style="background:#ff4444;color:#fff;font-size:10px;font-weight:700;padding:2px 7px;border-radius:10px;margin-left:auto;"><?php echo $stockBadge['total']; ?></span>
            <?php endif; ?>
        </a>
        <a href="stock.php" <?php echo basename($_SERVER['PHP_SELF']) == 'stock.php' ? 'class="active"' : ''; ?>>
            Stock
        </a>
        <a href="fournisseurs.php" <?php echo basename($_SERVER['PHP_SELF']) == 'fournisseurs.php' ? 'class="active"' : ''; ?>>
            Fournisseurs
        </a>
        <a href="promotions.php" <?php echo basename($_SERVER['PHP_SELF']) == 'promotions.php' ? 'class="active"' : ''; ?>>
            Promotions
        </a>
    </div>

    <!-- STEP 2 - CLIENTS -->
    <div class="sidebar-section">
        <div class="sidebar-label">2. Clients</div>
        <a href="clients.php" <?php echo basename($_SERVER['PHP_SELF']) == 'clients.php' ? 'class="active"' : ''; ?>>
            Clients
        </a>
        <a href="voitures.php" <?php echo basename($_SERVER['PHP_SELF']) == 'voitures.php' ? 'class="active"' : ''; ?>>
            Voitures
        </a>
        <a href="abonnements.php" <?php echo basename($_SERVER['PHP_SELF']) == 'abonnements.php' ? 'class="active"' : ''; ?>>
            Abonnements
        </a>
    </div>

    <!-- STEP 3 - OPERATIONS -->
    <div class="sidebar-section">
        <div class="sidebar-label">3. Opérations</div>
        <a href="rendezvous.php" <?php echo basename($_SERVER['PHP_SELF']) == 'rendezvous.php' ? 'class="active"' : ''; ?>>
            Rendez-vous
            <?php
            $rdvBadge = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM rendezvous WHERE statut = 'En attente' AND idowner = $idowner AND date_rdv >= CURDATE()"));
            if($rdvBadge['total'] > 0):
            ?>
            <span style="background:#ff8c00;color:#0a0b0f;font-size:10px;font-weight:700;padding:2px 7px;border-radius:10px;margin-left:auto;"><?php echo $rdvBadge['total']; ?></span>
            <?php endif; ?>
        </a>
        <a href="interventions.php" <?php echo basename($_SERVER['PHP_SELF']) == 'interventions.php' ? 'class="active"' : ''; ?>>
            Interventions
            <?php
            $intBadge = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM intervention WHERE statut = 'En attente' AND idowner = $idowner"));
            if($intBadge['total'] > 0):
            ?>
            <span style="background:#818cf8;color:#fff;font-size:10px;font-weight:700;padding:2px 7px;border-radius:10px;margin-left:auto;"><?php echo $intBadge['total']; ?></span>
            <?php endif; ?>
        </a>
        <a href="ventes.php" <?php echo basename($_SERVER['PHP_SELF']) == 'ventes.php' ? 'class="active"' : ''; ?>>
            Ventes
        </a>
    </div>

    <!-- ADMINISTRATION -->
    <div class="sidebar-section">
        <div class="sidebar-label">Administration</div>
        <a href="parametres.php" <?php echo basename($_SERVER['PHP_SELF']) == 'parametres.php' ? 'class="active"' : ''; ?>>
            Paramètres
        </a>
    </div>

</div>