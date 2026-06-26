<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($con, "DELETE FROM abonnement WHERE idabonnement = $id AND idowner = $idowner");
    header('Location: abonnements.php');
    exit();
}

$result = mysqli_query($con, "SELECT a.*, c.nomclient FROM abonnement a, client c WHERE a.idclient = c.idclient AND a.idowner = $idowner");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Abonnements</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title">Gestion des Abonnements</div>
                <a href="abonnement_form.php" class="btn-add">+ Ajouter</a>
            </div>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Type</th>
                            <th>Prix</th>
                            <th>Nb Lavages</th>
                            <th>Début</th>
                            <th>Fin</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['idabonnement']; ?></td>
                            <td><?php echo $row['nomclient']; ?></td>
                            <td><?php echo $row['typeabonnement']; ?></td>
                            <td><?php echo $row['prix']; ?> DH</td>
                            <td><?php echo $row['nblavages'] == -1 ? 'Illimité' : $row['nblavages']; ?></td>
                            <td><?php echo $row['datedebut']; ?></td>
                            <td><?php echo $row['datefin']; ?></td>
                            <td>
                                <?php $color = $row['statut'] == 'Actif' ? '#4ade80' : '#ff4444'; ?>
                                <span style="color:<?php echo $color; ?>;font-weight:600;"><?php echo $row['statut']; ?></span>
                            </td>
                            <td>
                                <a href="abonnement_form.php?id=<?php echo $row['idabonnement']; ?>" class="btn-edit">Modifier</a>
                                <a href="abonnements.php?delete=<?php echo $row['idabonnement']; ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr?')">Supprimer</a>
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