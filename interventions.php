<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($con, "DELETE FROM intervention WHERE idintervention = $id AND idowner = $idowner");
    header('Location: interventions.php');
    exit();
}

// Handle Terminer — auto create vente
if(isset($_GET['terminer'])){
    $id = $_GET['terminer'];

    // Get intervention details
    $intResult = mysqli_query($con, "SELECT * FROM intervention WHERE idintervention = $id AND idowner = $idowner");
    $int = mysqli_fetch_assoc($intResult);

    if($int){
        // Get service price
        $serviceResult = mysqli_query($con, "SELECT prix FROM service WHERE idservice = " . $int['idservice']);
        $service = mysqli_fetch_assoc($serviceResult);
        $montant = $int['montant'] > 0 ? $int['montant'] : $service['prix'];

        // Check promotion
        $countResult = mysqli_query($con, "SELECT COUNT(*) as total FROM vente WHERE idclient = " . $int['idclient'] . " AND idowner = $idowner AND MONTH(datevente) = MONTH(CURDATE()) AND YEAR(datevente) = YEAR(CURDATE())");
        $count = mysqli_fetch_assoc($countResult);
        $nbVisites = $count['total'];

        $promoResult = mysqli_query($con, "SELECT * FROM promotion WHERE nbvisites = " . ($nbVisites + 1) . " AND idowner = $idowner");
        $promo = mysqli_fetch_assoc($promoResult);

        $remise = 0;
        if($promo){
            $remise = $promo['remise'];
        }

        // Check abonnement
        $aboResult = mysqli_query($con, "SELECT * FROM abonnement WHERE idclient = " . $int['idclient'] . " AND idowner = $idowner AND statut = 'Actif' AND datefin >= CURDATE()");
        $abo = mysqli_fetch_assoc($aboResult);
        if($abo){
            $montant = 0;
            $remise = 100;
            if($abo['nblavages'] != -1){
                $remaining = $abo['nblavages'] - 1;
                mysqli_query($con, "UPDATE abonnement SET nblavages = nblavages - 1 WHERE idabonnement = " . $abo['idabonnement']);
                if($remaining == 0){
                    mysqli_query($con, "UPDATE abonnement SET statut = 'Expiré' WHERE idabonnement = " . $abo['idabonnement']);
                }
            }
        }

        $montantFinal = $montant - ($montant * $remise / 100);

        // Create vente automatically
        mysqli_query($con, "INSERT INTO vente (idclient, idvoiture, idservice, idemploye, idagence, datevente, montant, remise, idowner) VALUES (" . $int['idclient'] . ", " . $int['idvoiture'] . ", " . $int['idservice'] . ", " . $int['idemploye'] . ", " . $int['idagence'] . ", CURDATE(), $montantFinal, $remise, $idowner)");

        $idvente = mysqli_insert_id($con);

        // Update intervention statut to Terminé
        mysqli_query($con, "UPDATE intervention SET statut = 'Terminé' WHERE idintervention = $id AND idowner = $idowner");

        // Redirect to facture
        header('Location: facture.php?id=' . $idvente);
        exit();
    }
}

$search = isset($_GET['search']) ? $_GET['search'] : '';

if($search != ''){
    $result = mysqli_query($con, "SELECT i.*, c.nomclient, v.immatriculation, s.nomservice, e.nom as employe, a.nomagence FROM intervention i, client c, voiture v, service s, employe e, agence a WHERE i.idclient = c.idclient AND i.idvoiture = v.idvoiture AND i.idservice = s.idservice AND i.idemploye = e.idemploye AND i.idagence = a.idagence AND i.idowner = $idowner AND (c.nomclient LIKE '%$search%' OR v.immatriculation LIKE '%$search%' OR s.nomservice LIKE '%$search%' OR e.nom LIKE '%$search%' OR i.statut LIKE '%$search%')");
} else {
    $result = mysqli_query($con, "SELECT i.*, c.nomclient, v.immatriculation, s.nomservice, e.nom as employe, a.nomagence FROM intervention i, client c, voiture v, service s, employe e, agence a WHERE i.idclient = c.idclient AND i.idvoiture = v.idvoiture AND i.idservice = s.idservice AND i.idemploye = e.idemploye AND i.idagence = a.idagence AND i.idowner = $idowner ORDER BY i.dateintervention DESC");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Interventions</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title">Gestion des Interventions</div>
                <a href="intervention_form.php" class="btn-add">+ Ajouter</a>
            </div>
            <div style="margin-bottom:20px;">
                <form method="GET" style="display:flex;gap:10px;">
                    <input type="text" name="search" placeholder="Rechercher par client, voiture, service, employé, statut..." value="<?php echo $search; ?>" style="flex:1;padding:10px 16px;background:#15171f;border:1px solid #1a1d2e;border-radius:8px;color:#e2e8f0;font-size:14px;outline:none;">
                    <button type="submit" class="btn-add">Rechercher</button>
                    <a href="interventions.php" class="btn-cancel" style="padding:10px 16px;display:flex;align-items:center;">Réinitialiser</a>
                </form>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Voiture</th>
                            <th>Service</th>
                            <th>Employé</th>
                            <th>Date</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <?php if($row['photo']): ?>
                                <img src="<?php echo $row['photo']; ?>" class="photo-thumb" style="width:60px;height:40px;object-fit:cover;border-radius:6px;" onclick="openPhoto('<?php echo $row['photo']; ?>')">
                                <?php else: ?>
                                <span style="color:#3d4461;font-size:12px;">Aucune</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $row['idintervention']; ?></td>
                            <td><?php echo $row['nomclient']; ?></td>
                            <td><?php echo $row['immatriculation']; ?></td>
                            <td><?php echo $row['nomservice']; ?></td>
                            <td><?php echo $row['employe']; ?></td>
                            <td><?php echo $row['dateintervention']; ?></td>
                            <td>
                                <?php
                                $color = '#94a3b8';
                                if($row['statut'] == 'Terminé') $color = '#4ade80';
                                if($row['statut'] == 'En cours') $color = '#ff8c00';
                                if($row['statut'] == 'En attente') $color = '#818cf8';
                                ?>
                                <span style="color:<?php echo $color; ?>;font-weight:600;"><?php echo $row['statut']; ?></span>
                            </td>
                            <td>
                                <?php if($row['statut'] != 'Terminé'): ?>
                                <a href="interventions.php?terminer=<?php echo $row['idintervention']; ?>" class="btn-add" style="font-size:12px;padding:6px 12px;" onclick="return confirm('Terminer cette intervention et créer la facture?')">✓ Terminer</a>
                                <?php endif; ?>
                                <a href="intervention_form.php?id=<?php echo $row['idintervention']; ?>" class="btn-edit">Modifier</a>
                                <a href="interventions.php?delete=<?php echo $row['idintervention']; ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr?')">Supprimer</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>