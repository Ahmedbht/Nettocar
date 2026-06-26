<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';
$idowner = $_SESSION['idowner'];
// Filter
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'month';

if($filter == 'month'){
    $whereDate = "WHERE MONTH(datevente) = MONTH(CURDATE()) AND YEAR(datevente) = YEAR(CURDATE())";
    $whereIntDate = "WHERE MONTH(dateintervention) = MONTH(CURDATE()) AND YEAR(dateintervention) = YEAR(CURDATE())";
    $filterLabel = "Ce mois";
} else if($filter == '6months'){
    $whereDate = "WHERE datevente >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)";
    $whereIntDate = "WHERE dateintervention >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)";
    $filterLabel = "6 derniers mois";
} else {
    $whereDate = "WHERE YEAR(datevente) = YEAR(CURDATE())";
    $whereIntDate = "WHERE YEAR(dateintervention) = YEAR(CURDATE())";
    $filterLabel = "Cette année";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Dashboard</title>
    <?php include 'includes/head.php'; ?>
    <style>
        .welcome {
            background: linear-gradient(135deg, #0f1117, #15171f);
            border: 1px solid #1a1d2e;
            border-radius: 12px;
            padding: 24px 32px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .welcome h2 {
            color: #fff;
            font-size: 22px;
            font-weight: 700;
        }
        .welcome p {
            color: #3d4461;
            font-size: 13px;
            margin-top: 4px;
        }
        .welcome span {
            color: #ff8c00;
        }
        .date-badge {
            background: #1a1d2e;
            color: #94a3b8;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
        }
        .section-title {
            color: #ff8c00;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 12px;
            margin-top: 24px;
        }
        .alerts-box {
            background: #1a0a0a;
            border: 1px solid #ff4444;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
        }
        .alerts-box .alert-title {
            color: #ff4444;
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 8px;
        }
        .alerts-box .alert-item {
            color: #ff8888;
            font-size: 13px;
            padding: 4px 0;
            border-bottom: 1px solid #2a1010;
        }
        .recent-table {
            background: #0f1117;
            border: 1px solid #1a1d2e;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 24px;
        }
        .recent-table-header {
            padding: 16px 20px;
            border-bottom: 1px solid #1a1d2e;
            color: #fff;
            font-weight: 600;
            font-size: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .recent-table-header a {
            color: #ff8c00;
            font-size: 12px;
            text-decoration: none;
        }
        .recent-table table {
            margin-bottom: 0;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .stat-card {
            background: #0f1117;
            border: 1px solid #1a1d2e;
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            background: #1a1d2e;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }
        .stat-info .value {
            font-size: 24px;
            font-weight: 800;
            color: #ff8c00;
        }
        .stat-info .label {
            color: #3d4461;
            font-size: 12px;
            margin-top: 2px;
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">

            <!-- WELCOME -->
            <div class="welcome">
                <div>
                    <h2>Bonjour, <span><?php echo $_SESSION['user']['username']; ?></span> 🤝</h2>
                    <p>Voici un aperçu de votre agence — <strong style="color:#ff8c00;"><?php echo $filterLabel; ?></strong></p>
                </div>
                <div class="date-badge"><?php echo date('d/m/Y'); ?></div>
            </div>

            <!-- FILTER BUTTONS -->
            <div style="display:flex;gap:10px;margin-bottom:20px;">
                <a href="?filter=month" class="btn-add" style="<?php echo $filter == 'month' ? '' : 'background:#1a1d2e;color:#94a3b8;'; ?>">Ce mois</a>
                <a href="?filter=6months" class="btn-add" style="<?php echo $filter == '6months' ? '' : 'background:#1a1d2e;color:#94a3b8;'; ?>">6 mois</a>
                <a href="?filter=year" class="btn-add" style="<?php echo $filter == 'year' ? '' : 'background:#1a1d2e;color:#94a3b8;'; ?>">Cette année</a>
            </div>

            <?php
            // Stats today
            $ventesToday = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM vente WHERE datevente = CURDATE() AND idowner = $idowner"));
$caToday = mysqli_fetch_assoc(mysqli_query($con, "SELECT SUM(montant) as total FROM vente WHERE datevente = CURDATE() AND idowner = $idowner"));
$alerts = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM produit WHERE quantite <= seuilalerte AND idowner = $idowner"));
$interventionsAttente = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM intervention WHERE statut = 'En attente' AND idowner = $idowner"));
$interventionsEnCours = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM intervention WHERE statut = 'En cours' AND idowner = $idowner"));
$totalClients = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM client WHERE idowner = $idowner"));
$totalVentes = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM vente $whereDate AND idowner = $idowner"));
$totalCA = mysqli_fetch_assoc(mysqli_query($con, "SELECT SUM(montant) as total FROM vente $whereDate AND idowner = $idowner"));
            ?>

            <!-- TODAY CARDS -->
            <div class="section-title">Aujourd'hui</div>
            <div class="cards">
                <div class="card">
                    <div class="card-label">Ventes aujourd'hui</div>
                    <div class="card-value"><?php echo $ventesToday['total']; ?></div>
                    <div class="card-sub">Total du jour</div>
                </div>
                <div class="card">
                    <div class="card-label">CA aujourd'hui</div>
                    <div class="card-value"><?php echo number_format($caToday['total'] ? $caToday['total'] : 0, 2); ?> DH</div>
                    <div class="card-sub">Chiffre d'affaires</div>
                </div>
                <div class="card">
                    <div class="card-label">Alertes stock</div>
                    <div class="card-value" style="color:<?php echo $alerts['total'] > 0 ? '#ff4444' : '#4ade80'; ?>">
                        <?php echo $alerts['total']; ?>
                    </div>
                    <div class="card-sub">Produits en alerte</div>
                </div>
                <div class="card">
                    <div class="card-label">En attente</div>
                    <div class="card-value"><?php echo $interventionsAttente['total']; ?></div>
                    <div class="card-sub">Interventions</div>
                </div>
            </div>

            <!-- GLOBAL STATS -->
            <div class="section-title">Statistiques — <?php echo $filterLabel; ?></div>
            <div class="grid-2">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-info">
                        <div class="value"><?php echo $totalClients['total']; ?></div>
                        <div class="label">Total Clients</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-info">
                        <div class="value"><?php echo number_format($totalCA['total'] ? $totalCA['total'] : 0, 2); ?> DH</div>
                        <div class="label">CA — <?php echo $filterLabel; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🛒</div>
                    <div class="stat-info">
                        <div class="value"><?php echo $totalVentes['total']; ?></div>
                        <div class="label">Ventes — <?php echo $filterLabel; ?></div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🔧</div>
                    <div class="stat-info">
                        <div class="value"><?php echo $interventionsEnCours['total']; ?></div>
                        <div class="label">Interventions En cours</div>
                    </div>
                </div>
            </div>

            <?php if($alerts['total'] > 0): ?>
            <!-- STOCK ALERTS -->
            <div class="section-title">Alertes Stock</div>
            <div class="alerts-box">
                <div class="alert-title">⚠️ <?php echo $alerts['total']; ?> produit(s) en alerte!</div>
                <?php
                $alertProduits = mysqli_query($con, "SELECT nomproduit, quantite, seuilalerte FROM produit WHERE quantite <= seuilalerte");
                while($p = mysqli_fetch_assoc($alertProduits)):
                ?>
                <div class="alert-item">
                    <?php echo $p['nomproduit']; ?> — Stock: <?php echo $p['quantite']; ?> / Seuil: <?php echo $p['seuilalerte']; ?>
                </div>
                <?php endwhile; ?>
            </div>
            <?php endif; ?>

            <!-- RECENT INTERVENTIONS -->
            <div class="section-title">Interventions récentes</div>
            <div class="recent-table">
                <div class="recent-table-header">
                    <span>Dernières interventions</span>
                    <a href="interventions.php">Voir tout →</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Voiture</th>
                            <th>Service</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recentInterventions = mysqli_query($con, "SELECT i.*, c.nomclient, v.immatriculation, s.nomservice FROM intervention i, client c, voiture v, service s WHERE i.idclient = c.idclient AND i.idvoiture = v.idvoiture AND i.idservice = s.idservice ORDER BY i.dateintervention DESC LIMIT 5");
                        while($row = mysqli_fetch_assoc($recentInterventions)):
                        $color = '#94a3b8';
                        if($row['statut'] == 'Terminé') $color = '#4ade80';
                        if($row['statut'] == 'En cours') $color = '#ff8c00';
                        if($row['statut'] == 'En attente') $color = '#818cf8';
                        ?>
                        <tr>
                            <td><?php echo $row['nomclient']; ?></td>
                            <td><?php echo $row['immatriculation']; ?></td>
                            <td><?php echo $row['nomservice']; ?></td>
                            <td><span style="color:<?php echo $color; ?>;font-weight:600;"><?php echo $row['statut']; ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- RECENT VENTES -->
            <div class="section-title">Ventes récentes</div>
            <div class="recent-table">
                <div class="recent-table-header">
                    <span>Dernières ventes</span>
                    <a href="ventes.php">Voir tout →</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Montant</th>
                            <th>Remise</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $recentVentes = mysqli_query($con, "SELECT v.*, c.nomclient, s.nomservice FROM vente v, client c, service s WHERE v.idclient = c.idclient AND v.idservice = s.idservice ORDER BY v.datevente DESC LIMIT 5");
                        while($row = mysqli_fetch_assoc($recentVentes)):
                        ?>
                        <tr>
                            <td><?php echo $row['nomclient']; ?></td>
                            <td><?php echo $row['nomservice']; ?></td>
                            <td><?php echo $row['datevente']; ?></td>
                            <td style="color:#ff8c00;font-weight:600;"><?php echo $row['montant']; ?> DH</td>
                            <td><?php echo $row['remise']; ?>%</td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</body>
</html>