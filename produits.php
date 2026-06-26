<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($con, "DELETE FROM produit WHERE idproduit = $id AND idowner = $idowner");
    header('Location: produits.php');
    exit();
}

$result = mysqli_query($con, "SELECT * FROM produit WHERE idowner = $idowner");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Produits</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title">Gestion des Produits</div>
                <a href="produit_form.php" class="btn-add">+ Ajouter</a>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Quantité</th>
                            <th>Seuil Alerte</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['idproduit']; ?></td>
                            <td><?php echo $row['nomproduit']; ?></td>
                            <td><?php echo $row['quantite']; ?></td>
                            <td><?php echo $row['seuilalerte']; ?></td>
                            <td>
                                <?php if($row['quantite'] <= $row['seuilalerte']): ?>
                                    <span style="color:#ff4444;font-weight:600;">Alerte</span>
                                <?php else: ?>
                                    <span style="color:#4ade80;font-weight:600;">OK</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="produit_form.php?id=<?php echo $row['idproduit']; ?>" class="btn-edit">Modifier</a>
                                <a href="produits.php?delete=<?php echo $row['idproduit']; ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr?')">Supprimer</a>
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