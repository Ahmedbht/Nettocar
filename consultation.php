<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];

$totalVentes = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM vente WHERE idowner = $idowner"));
$totalCA = mysqli_fetch_assoc(mysqli_query($con, "SELECT SUM(montant) as total FROM vente WHERE idowner = $idowner"));
$totalClients = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM client WHERE idowner = $idowner"));
$totalInterventions = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as total FROM intervention WHERE idowner = $idowner"));

$view = isset($_GET['view']) ? $_GET['view'] : 'ventes';

if($view == 'ventes'){
    $result = mysqli_query($con, "SELECT c.nomclient as Client, COUNT(v.idvente) as NbVentes, SUM(v.montant) as TotalMontant FROM vente v, client c WHERE v.idclient = c.idclient AND v.idowner = $idowner GROUP BY c.nomclient ORDER BY NbVentes DESC");
    $headers = array('Client', 'Nb Ventes', 'Total Montant');
} else if($view == 'interventions'){
    $result = mysqli_query($con, "SELECT statut, COUNT(*) as Nombre FROM intervention WHERE idowner = $idowner GROUP BY statut");
    $headers = array('Statut', 'Nombre');
} else {
    $result = mysqli_query($con, "SELECT s.nomservice as Service, COUNT(v.idvente) as NbVentes, SUM(v.montant) as ChiffreAffaires FROM vente v, service s WHERE v.idservice = s.idservice AND v.idowner = $idowner GROUP BY s.nomservice ORDER BY ChiffreAffaires DESC");
    $headers = array('Service', 'Nb Ventes', "Chiffre d'Affaires");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Consultation</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title">Consultation</div>
            </div>

            <div class="cards" style="grid-template-columns:repeat(4,1fr);">
                <div class="card">
                    <div class="card-label">Total Ventes</div>
                    <div class="card-value"><?php echo $totalVentes['total']; ?></div>
                </div>
                <div class="card">
                    <div class="card-label">Chiffre d'affaires</div>
                    <div class="card-value"><?php echo number_format($totalCA['total'] ? $totalCA['total'] : 0, 2); ?> DH</div>
                </div>
                <div class="card">
                    <div class="card-label">Total Clients</div>
                    <div class="card-value"><?php echo $totalClients['total']; ?></div>
                </div>
                <div class="card">
                    <div class="card-label">Total Interventions</div>
                    <div class="card-value"><?php echo $totalInterventions['total']; ?></div>
                </div>
            </div>

            <div style="display:flex;gap:12px;margin-bottom:24px;">
                <a href="?view=ventes" class="btn-add" style="<?php echo $view == 'ventes' ? '' : 'background:#1a1d2e;color:#94a3b8;'; ?>">Ventes par client</a>
                <a href="?view=interventions" class="btn-add" style="<?php echo $view == 'interventions' ? '' : 'background:#1a1d2e;color:#94a3b8;'; ?>">Interventions par statut</a>
                <a href="?view=ca" class="btn-add" style="<?php echo $view == 'ca' ? '' : 'background:#1a1d2e;color:#94a3b8;'; ?>">Chiffre d'affaires</a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <?php foreach($headers as $h): ?>
                            <th><?php echo $h; ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <?php foreach($row as $val): ?>
                            <td><?php echo $val; ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>