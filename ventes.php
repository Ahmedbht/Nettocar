<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($con, "DELETE FROM vente WHERE idvente = $id AND idowner = $idowner");
    header('Location: ventes.php');
    exit();
}

$search = isset($_GET['search']) ? $_GET['search'] : '';

if($search != ''){
    $result = mysqli_query($con, "SELECT v.*, c.nomclient, vo.immatriculation, s.nomservice, e.nom as employe FROM vente v, client c, voiture vo, service s, employe e WHERE v.idclient = c.idclient AND v.idvoiture = vo.idvoiture AND v.idservice = s.idservice AND v.idemploye = e.idemploye AND v.idowner = $idowner AND (c.nomclient LIKE '%$search%' OR vo.immatriculation LIKE '%$search%' OR s.nomservice LIKE '%$search%' OR e.nom LIKE '%$search%')");
} else {
    $result = mysqli_query($con, "SELECT v.*, c.nomclient, vo.immatriculation, s.nomservice, e.nom as employe FROM vente v, client c, voiture vo, service s, employe e WHERE v.idclient = c.idclient AND v.idvoiture = vo.idvoiture AND v.idservice = s.idservice AND v.idemploye = e.idemploye AND v.idowner = $idowner");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Ventes</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title">Gestion des Ventes</div>
                <a href="vente_form.php" class="btn-add">+ Ajouter</a>
            </div>
            <div style="margin-bottom:20px;">
                <form method="GET" style="display:flex;gap:10px;">
                    <input type="text" name="search" placeholder="Rechercher par client, voiture, service, employé..." value="<?php echo $search; ?>" style="flex:1;padding:10px 16px;background:#15171f;border:1px solid #1a1d2e;border-radius:8px;color:#e2e8f0;font-size:14px;outline:none;">
                    <button type="submit" class="btn-add">Rechercher</button>
                    <a href="ventes.php" class="btn-cancel" style="padding:10px 16px;display:flex;align-items:center;">Réinitialiser</a>
                </form>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Voiture</th>
                            <th>Service</th>
                            <th>Employé</th>
                            <th>Date</th>
                            <th>Montant</th>
                            <th>Remise</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['idvente']; ?></td>
                            <td><?php echo $row['nomclient']; ?></td>
                            <td><?php echo $row['immatriculation']; ?></td>
                            <td><?php echo $row['nomservice']; ?></td>
                            <td><?php echo $row['employe']; ?></td>
                            <td><?php echo $row['datevente']; ?></td>
                            <td style="color:#ff8c00;font-weight:600;"><?php echo $row['montant']; ?> DH</td>
                            <td><?php echo $row['remise']; ?>%</td>
                            <td>
                                <a href="facture.php?id=<?php echo $row['idvente']; ?>" target="_blank" class="btn-edit">Facture</a>
                                <a href="ventes.php?delete=<?php echo $row['idvente']; ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr?')">Supprimer</a>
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