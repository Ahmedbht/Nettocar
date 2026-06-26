<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];

$clients = mysqli_query($con, "SELECT * FROM client WHERE idowner = $idowner");
$voitures = mysqli_query($con, "SELECT v.*, c.nomclient FROM voiture v, client c WHERE v.idclient = c.idclient AND v.idowner = $idowner");
$services = mysqli_query($con, "SELECT * FROM service WHERE idowner = $idowner");
$employes = mysqli_query($con, "SELECT * FROM employe WHERE idowner = $idowner");
$agences = mysqli_query($con, "SELECT * FROM agence WHERE idowner = $idowner");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $idclient = $_POST['idclient'];
    $idvoiture = $_POST['idvoiture'];
    $idservice = $_POST['idservice'];
    $idemploye = $_POST['idemploye'];
    $idagence = $_POST['idagence'];
    $datevente = $_POST['datevente'];
    $montant = $_POST['montant'];

    // Check promotion
    $countResult = mysqli_query($con, "SELECT COUNT(*) as total FROM vente WHERE idclient = $idclient AND idowner = $idowner AND MONTH(datevente) = MONTH(CURDATE()) AND YEAR(datevente) = YEAR(CURDATE())");
    $count = mysqli_fetch_assoc($countResult);
    $nbVisites = $count['total'];

    $promoResult = mysqli_query($con, "SELECT * FROM promotion WHERE nbvisites = " . ($nbVisites + 1) . " AND idowner = $idowner");
    $promo = mysqli_fetch_assoc($promoResult);

    $remise = 0;
    if($promo){
        $remise = $promo['remise'];
    }

    $montantFinal = $montant - ($montant * $remise / 100);

    // Check abonnement
    $aboResult = mysqli_query($con, "SELECT * FROM abonnement WHERE idclient = $idclient AND idowner = $idowner AND statut = 'Actif' AND datefin >= CURDATE()");
    $abo = mysqli_fetch_assoc($aboResult);
    if($abo){
        $montantFinal = 0;
        $remise = 100;
        if($abo['nblavages'] != -1){
            $remaining = $abo['nblavages'] - 1;
            mysqli_query($con, "UPDATE abonnement SET nblavages = nblavages - 1 WHERE idabonnement = " . $abo['idabonnement']);
            if($remaining == 0){
                mysqli_query($con, "UPDATE abonnement SET statut = 'Expiré' WHERE idabonnement = " . $abo['idabonnement']);
            }
        }
    }

    mysqli_query($con, "INSERT INTO vente (idclient, idvoiture, idservice, idemploye, idagence, datevente, montant, remise, idowner) VALUES ('$idclient', '$idvoiture', '$idservice', '$idemploye', '$idagence', '$datevente', '$montantFinal', '$remise', $idowner)");

    header('Location: ventes.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Vente</title>
    <?php include 'includes/head.php'; ?>
    <script>
    function checkAbonnement(idclient) {
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'check_abonnement.php?idclient=' + idclient, true);
        xhr.onreadystatechange = function() {
            if(xhr.readyState == 4 && xhr.status == 200) {
                var response = JSON.parse(xhr.responseText);
                if(response.hasAbonnement) {
                    document.getElementById('montant').value = 0;
                    document.getElementById('montant').readOnly = true;
                    document.getElementById('abo-message').innerHTML = '✅ Client abonné — ' + response.type + ' — Lavage inclus!';
                    document.getElementById('abo-message').style.color = '#4ade80';
                } else {
                    document.getElementById('montant').value = '';
                    document.getElementById('montant').readOnly = false;
                    document.getElementById('abo-message').innerHTML = '';
                }
            }
        };
        xhr.send();
    }
    </script>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title">Ajouter une Vente</div>
            </div>
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label>Client</label>
                        <select name="idclient" onchange="checkAbonnement(this.value)">
                            <?php while($c = mysqli_fetch_assoc($clients)): ?>
                            <option value="<?php echo $c['idclient']; ?>"><?php echo $c['nomclient']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Voiture</label>
                        <select name="idvoiture">
                            <?php while($v = mysqli_fetch_assoc($voitures)): ?>
                            <option value="<?php echo $v['idvoiture']; ?>"><?php echo $v['immatriculation']; ?> - <?php echo $v['nomclient']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Service</label>
                        <select name="idservice">
                            <?php while($s = mysqli_fetch_assoc($services)): ?>
                            <option value="<?php echo $s['idservice']; ?>"><?php echo $s['nomservice']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Employé</label>
                        <select name="idemploye">
                            <?php while($e = mysqli_fetch_assoc($employes)): ?>
                            <option value="<?php echo $e['idemploye']; ?>"><?php echo $e['nom']; ?> <?php echo $e['prenom']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Agence</label>
                        <select name="idagence">
                            <?php while($a = mysqli_fetch_assoc($agences)): ?>
                            <option value="<?php echo $a['idagence']; ?>"><?php echo $a['nomagence']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="datevente" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Montant (DH)</label>
                        <div id="abo-message" style="margin-bottom:10px;font-size:13px;font-weight:600;"></div>
                        <input type="number" name="montant" id="montant" required>
                    </div>
                    <button type="submit" class="btn-save">Ajouter</button>
                    <a href="ventes.php" class="btn-cancel">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>