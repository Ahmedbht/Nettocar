<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];

$ventesParMois = mysqli_query($con, "SELECT MONTH(datevente) as mois, COUNT(*) as total FROM vente WHERE idowner = $idowner GROUP BY MONTH(datevente) ORDER BY mois");
$servicesVendus = mysqli_query($con, "SELECT s.nomservice, COUNT(v.idvente) as total FROM vente v, service s WHERE v.idservice = s.idservice AND v.idowner = $idowner GROUP BY s.nomservice ORDER BY total DESC");
$topClients = mysqli_query($con, "SELECT c.nomclient, COUNT(v.idvente) as total FROM vente v, client c WHERE v.idclient = c.idclient AND v.idowner = $idowner GROUP BY c.nomclient ORDER BY total DESC LIMIT 5");
$stockProduits = mysqli_query($con, "SELECT nomproduit, quantite, seuilalerte FROM produit WHERE idowner = $idowner ORDER BY quantite ASC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Statistiques</title>
    <?php include 'includes/head.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title">Statistiques</div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:24px;">

                <div style="background:#0f1117;border:1px solid #1a1d2e;border-radius:12px;padding:20px;">
                    <div style="color:#ff8c00;font-weight:700;margin-bottom:16px;">Ventes par Mois</div>
                    <canvas id="chart1"></canvas>
                </div>

                <div style="background:#0f1117;border:1px solid #1a1d2e;border-radius:12px;padding:20px;">
                    <div style="color:#ff8c00;font-weight:700;margin-bottom:16px;">Services les + vendus</div>
                    <canvas id="chart2"></canvas>
                </div>

                <div style="background:#0f1117;border:1px solid #1a1d2e;border-radius:12px;padding:20px;">
                    <div style="color:#ff8c00;font-weight:700;margin-bottom:16px;">Top 5 Clients</div>
                    <canvas id="chart3"></canvas>
                </div>

                <div style="background:#0f1117;border:1px solid #1a1d2e;border-radius:12px;padding:20px;">
                    <div style="color:#ff8c00;font-weight:700;margin-bottom:16px;">Stock par Produit</div>
                    <canvas id="chart4"></canvas>
                </div>

            </div>
        </div>
    </div>

<script>
var mois = [];
var ventesData = [];
<?php while($row = mysqli_fetch_assoc($ventesParMois)): ?>
mois.push('Mois <?php echo $row['mois']; ?>');
ventesData.push(<?php echo $row['total']; ?>);
<?php endwhile; ?>

new Chart(document.getElementById('chart1'), {
    type: 'bar',
    data: {
        labels: mois,
        datasets: [{
            label: 'Ventes',
            data: ventesData,
            backgroundColor: '#ff8c00'
        }]
    },
    options: {
        plugins: { legend: { labels: { color: '#94a3b8' } } },
        scales: {
            x: { ticks: { color: '#94a3b8' }, grid: { color: '#1a1d2e' } },
            y: { ticks: { color: '#94a3b8', stepSize: 1 }, grid: { color: '#1a1d2e' } }
        }
    }
});

var services = [];
var servicesData = [];
<?php while($row = mysqli_fetch_assoc($servicesVendus)): ?>
services.push('<?php echo $row['nomservice']; ?>');
servicesData.push(<?php echo $row['total']; ?>);
<?php endwhile; ?>

new Chart(document.getElementById('chart2'), {
    type: 'pie',
    data: {
        labels: services,
        datasets: [{
            data: servicesData,
            backgroundColor: ['#ff8c00', '#0096c8', '#64c864', '#c86464', '#9664c8']
        }]
    },
    options: {
        plugins: { legend: { labels: { color: '#94a3b8' } } }
    }
});

var clients = [];
var clientsData = [];
<?php while($row = mysqli_fetch_assoc($topClients)): ?>
clients.push('<?php echo $row['nomclient']; ?>');
clientsData.push(<?php echo $row['total']; ?>);
<?php endwhile; ?>

new Chart(document.getElementById('chart3'), {
    type: 'bar',
    data: {
        labels: clients,
        datasets: [{
            label: 'Ventes',
            data: clientsData,
            backgroundColor: '#0096c8'
        }]
    },
    options: {
        indexAxis: 'y',
        plugins: { legend: { labels: { color: '#94a3b8' } } },
        scales: {
            x: { ticks: { color: '#94a3b8', stepSize: 1 }, grid: { color: '#1a1d2e' } },
            y: { ticks: { color: '#94a3b8' }, grid: { color: '#1a1d2e' } }
        }
    }
});

var produits = [];
var stockData = [];
var stockColors = [];
<?php while($row = mysqli_fetch_assoc($stockProduits)): ?>
produits.push('<?php echo $row['nomproduit']; ?>');
stockData.push(<?php echo $row['quantite']; ?>);
stockColors.push('<?php echo $row['quantite'] <= $row['seuilalerte'] ? '#ff4444' : '#4ade80'; ?>');
<?php endwhile; ?>

new Chart(document.getElementById('chart4'), {
    type: 'bar',
    data: {
        labels: produits,
        datasets: [{
            label: 'Stock',
            data: stockData,
            backgroundColor: stockColors
        }]
    },
    options: {
        plugins: { legend: { labels: { color: '#94a3b8' } } },
        scales: {
            x: { ticks: { color: '#94a3b8' }, grid: { color: '#1a1d2e' } },
            y: { ticks: { color: '#94a3b8', stepSize: 1 }, grid: { color: '#1a1d2e' } }
        }
    }
});
</script>
</body>
</html>