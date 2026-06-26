<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$id = isset($_GET['id']) ? $_GET['id'] : null;
if(!$id){ header('Location: ventes.php'); exit(); }

// Create parametres table if not exists
mysqli_query($con, "CREATE TABLE IF NOT EXISTS parametres (id INT AUTO_INCREMENT PRIMARY KEY, nomSociete VARCHAR(100), adresse VARCHAR(200), telephone VARCHAR(20), email VARCHAR(100), ville VARCHAR(50))");

// Get vente details
$result = mysqli_query($con, "SELECT v.idvente, v.datevente, v.montant, v.remise, c.nomclient, c.telephone as tel_client, vo.immatriculation, vo.marque, vo.modele, s.nomservice, s.prix as prix_service, e.nom as employe_nom, e.prenom as employe_prenom FROM vente v INNER JOIN client c ON v.idclient = c.idclient INNER JOIN voiture vo ON v.idvoiture = vo.idvoiture INNER JOIN service s ON v.idservice = s.idservice INNER JOIN employe e ON v.idemploye = e.idemploye WHERE v.idvente = $id");

if(!$result){ die("Erreur: " . mysqli_error($con)); }

$vente = mysqli_fetch_assoc($result);
if(!$vente){ header('Location: ventes.php'); exit(); }

// Get company info
$params = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM parametres LIMIT 1"));
$nomSociete = $params ? $params['nomSociete'] : 'NETTOCAR';
$adresse = $params ? $params['adresse'] : '';
$telephone = $params ? $params['telephone'] : '';
$email = $params ? $params['email'] : '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture #<?php echo str_pad($id, 4, '0', STR_PAD_LEFT); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f5f5f5;
            padding: 40px;
        }

        .facture {
            background: white;
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 2px solid #ff8c00;
        }

        .logo-section img {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }

        .logo-section h1 {
            color: #ff8c00;
            font-size: 28px;
            font-weight: 800;
        }

        .logo-section p {
            color: #666;
            font-size: 13px;
        }

        .facture-info {
            text-align: right;
        }

        .facture-info h2 {
            font-size: 24px;
            color: #333;
            margin-bottom: 8px;
        }

        .facture-info p {
            color: #666;
            font-size: 13px;
        }

        .facture-num {
            color: #ff8c00;
            font-size: 20px;
            font-weight: 700;
        }

        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
        }

        .info-box {
            width: 48%;
        }

        .info-box h3 {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: #999;
            margin-bottom: 10px;
        }

        .info-box p {
            font-size: 14px;
            color: #333;
            margin-bottom: 4px;
        }

        .info-box strong {
            color: #111;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        thead tr {
            background: #0a0b0f;
        }

        th {
            padding: 12px 16px;
            text-align: left;
            color: #ff8c00;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
            color: #333;
        }

        .totals {
            text-align: right;
            margin-bottom: 40px;
        }

        .totals table {
            width: 300px;
            margin-left: auto;
        }

        .totals td {
            padding: 8px 16px;
        }

        .totals .total-final {
            font-size: 18px;
            font-weight: 700;
            color: #ff8c00;
            border-top: 2px solid #ff8c00;
        }

        .footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #999;
            font-size: 13px;
        }

        .print-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #ff8c00;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        @media print {
            .print-btn { display: none; }
            body { background: white; padding: 0; }
            .facture { box-shadow: none; }
        }
    </style>
</head>
<body>

    <button class="print-btn" onclick="window.print()">Imprimer</button>

    <div class="facture">

        <!-- HEADER -->
        <div class="header">
            <div class="logo-section">
                <img src="assets/logo.png" alt="NETTOCAR">
                <h1><?php echo $nomSociete; ?></h1>
                <p><?php echo $adresse; ?></p>
                <p><?php echo $telephone; ?></p>
                <p><?php echo $email; ?></p>
            </div>
            <div class="facture-info">
                <h2>FACTURE</h2>
                <p class="facture-num">#<?php echo str_pad($id, 4, '0', STR_PAD_LEFT); ?></p>
                <p>Date: <?php echo date('d/m/Y', strtotime($vente['datevente'])); ?></p>
            </div>
        </div>

        <!-- CLIENT + VEHICULE INFO -->
        <div class="info-section">
            <div class="info-box">
                <h3>Client</h3>
                <p><strong><?php echo $vente['nomclient']; ?></strong></p>
                <p><?php echo $vente['tel_client']; ?></p>
            </div>
            <div class="info-box">
                <h3>Véhicule</h3>
                <p><strong><?php echo $vente['marque']; ?> <?php echo $vente['modele']; ?></strong></p>
                <p>Immatriculation: <?php echo $vente['immatriculation']; ?></p>
            </div>
        </div>

        <!-- SERVICE TABLE -->
        <table>
            <thead>
                <tr>
                    <th>Service</th>
                    <th>Employé</th>
                    <th>Prix HT</th>
                    <th>Remise</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $vente['nomservice']; ?></td>
                    <td><?php echo $vente['employe_nom'] . ' ' . $vente['employe_prenom']; ?></td>
                    <td><?php echo number_format($vente['prix_service'], 2); ?> DH</td>
                    <td><?php echo $vente['remise']; ?>%</td>
                    <td><?php echo number_format($vente['montant'], 2); ?> DH</td>
                </tr>
            </tbody>
        </table>

        <!-- TOTALS -->
        <div class="totals">
            <table>
                <tr>
                    <td>Prix HT:</td>
                    <td><?php echo number_format($vente['prix_service'], 2); ?> DH</td>
                </tr>
                <tr>
                    <td>Remise (<?php echo $vente['remise']; ?>%):</td>
                    <td>-<?php echo number_format($vente['prix_service'] * $vente['remise'] / 100, 2); ?> DH</td>
                </tr>
                <tr class="total-final">
                    <td>Total TTC:</td>
                    <td><?php echo number_format($vente['montant'], 2); ?> DH</td>
                </tr>
            </table>
        </div>

        <!-- FOOTER -->
        <div class="footer">
            <p>Merci de votre visite! — <?php echo $nomSociete; ?></p>
            <p><?php echo $adresse; ?> — <?php echo $telephone; ?></p>
        </div>

    </div>

</body>
</html>