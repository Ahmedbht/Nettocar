<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($con, "DELETE FROM promotion WHERE idpromo = $id AND idowner = $idowner");
    header('Location: promotions.php');
    exit();
}

$result = mysqli_query($con, "SELECT * FROM promotion WHERE idowner = $idowner");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Promotions</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title">Gestion des Promotions</div>
                <a href="promotion_form.php" class="btn-add">+ Ajouter</a>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Description</th>
                            <th>Nb Visites</th>
                            <th>Remise %</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['idpromo']; ?></td>
                            <td><?php echo $row['description']; ?></td>
                            <td><?php echo $row['nbvisites']; ?></td>
                            <td><?php echo $row['remise']; ?>%</td>
                            <td>
                                <a href="promotion_form.php?id=<?php echo $row['idpromo']; ?>" class="btn-edit">Modifier</a>
                                <a href="promotions.php?delete=<?php echo $row['idpromo']; ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr?')">Supprimer</a>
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