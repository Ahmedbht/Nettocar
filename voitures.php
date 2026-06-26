<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($con, "DELETE FROM voiture WHERE idvoiture = $id AND idowner = $idowner");
    header('Location: voitures.php');
    exit();
}

$result = mysqli_query($con, "SELECT v.*, c.nomclient FROM voiture v, client c WHERE v.idclient = c.idclient AND v.idowner = $idowner");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Voitures</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title">Gestion des Voitures</div>
                <a href="voiture_form.php" class="btn-add">+ Ajouter</a>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Immatriculation</th>
                            <th>Marque</th>
                            <th>Modèle</th>
                            <th>Couleur</th>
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
                            <td><?php echo $row['idvoiture']; ?></td>
                            <td><?php echo $row['nomclient']; ?></td>
                            <td><?php echo $row['immatriculation']; ?></td>
                            <td><?php echo $row['marque']; ?></td>
                            <td><?php echo $row['modele']; ?></td>
                            <td><?php echo $row['couleur']; ?></td>
                            <td>
                                <a href="voiture_form.php?id=<?php echo $row['idvoiture']; ?>" class="btn-edit">Modifier</a>
                                <a href="voitures.php?delete=<?php echo $row['idvoiture']; ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr?')">Supprimer</a>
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