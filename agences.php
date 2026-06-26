<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($con, "DELETE FROM agence WHERE idagence = $id AND idowner = $idowner");
    header('Location: agences.php');
    exit();
}

$result = mysqli_query($con, "SELECT * FROM agence WHERE idowner = $idowner");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Agences</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title">Gestion des Agences</div>
                <a href="agence_form.php" class="btn-add">+ Ajouter</a>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Adresse</th>
                            <th>Téléphone</th>
                            <th>Responsable</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['idagence']; ?></td>
                            <td><?php echo $row['nomagence']; ?></td>
                            <td><?php echo $row['adresse']; ?></td>
                            <td><?php echo $row['telephone']; ?></td>
                            <td><?php echo $row['responsable']; ?></td>
                            <td>
                                <a href="agence_form.php?id=<?php echo $row['idagence']; ?>" class="btn-edit">Modifier</a>
                                <a href="agences.php?delete=<?php echo $row['idagence']; ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr?')">Supprimer</a>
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