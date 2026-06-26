<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($con, "DELETE FROM fournisseur WHERE idfournisseur = $id AND idowner = $idowner");
    header('Location: fournisseurs.php');
    exit();
}

$result = mysqli_query($con, "SELECT * FROM fournisseur WHERE idowner = $idowner");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Fournisseurs</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title">Gestion des Fournisseurs</div>
                <a href="fournisseur_form.php" class="btn-add">+ Ajouter</a>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Téléphone</th>
                            <th>Email</th>
                            <th>Ville</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['idfournisseur']; ?></td>
                            <td><?php echo $row['nomfournisseur']; ?></td>
                            <td><?php echo $row['telephone']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['ville']; ?></td>
                            <td>
                                <a href="fournisseur_form.php?id=<?php echo $row['idfournisseur']; ?>" class="btn-edit">Modifier</a>
                                <a href="fournisseurs.php?delete=<?php echo $row['idfournisseur']; ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr?')">Supprimer</a>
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