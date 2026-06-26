<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($con, "DELETE FROM rendezvous WHERE id = $id AND idowner = $idowner");
    header('Location: rendezvous.php');
    exit();
}

$result = mysqli_query($con, "SELECT r.*, c.nomclient, s.nomservice, e.nom as employe, a.nomagence FROM rendezvous r, client c, service s, employe e, agence a WHERE r.idclient = c.idclient AND r.idservice = s.idservice AND r.idemploye = e.idemploye AND r.idagence = a.idagence AND r.idowner = $idowner ORDER BY r.date_rdv ASC, r.heure_rdv ASC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Rendez-vous</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title">Gestion des Rendez-vous</div>
                <a href="rendezvous_form.php" class="btn-add">+ Ajouter</a>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Service</th>
                            <th>Employé</th>
                            <th>Agence</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Statut</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['nomclient']; ?></td>
                            <td><?php echo $row['nomservice']; ?></td>
                            <td><?php echo $row['employe']; ?></td>
                            <td><?php echo $row['nomagence']; ?></td>
                            <td><?php echo $row['date_rdv']; ?></td>
                            <td><?php echo $row['heure_rdv']; ?></td>
                            <td>
                                <?php
                                $color = '#94a3b8';
                                if($row['statut'] == 'Confirmé') $color = '#4ade80';
                                if($row['statut'] == 'En attente') $color = '#818cf8';
                                if($row['statut'] == 'Annulé') $color = '#ff4444';
                                ?>
                                <span style="color:<?php echo $color; ?>;font-weight:600;"><?php echo $row['statut']; ?></span>
                            </td>
                            <td><?php echo $row['notes']; ?></td>
                            <td>
                                <a href="rendezvous_form.php?id=<?php echo $row['id']; ?>" class="btn-edit">Modifier</a>
                                <a href="rendezvous.php?delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr?')">Supprimer</a>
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