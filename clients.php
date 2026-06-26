<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($con, "DELETE FROM client WHERE idclient = $id AND idowner = $idowner");
    header('Location: clients.php');
    exit();
}

$search = isset($_GET['search']) ? $_GET['search'] : '';

if($search != ''){
    $result = mysqli_query($con, "SELECT * FROM client WHERE idowner = $idowner AND (nomclient LIKE '%$search%' OR telephone LIKE '%$search%' OR email LIKE '%$search%' OR ville LIKE '%$search%')");
} else {
    $result = mysqli_query($con, "SELECT * FROM client WHERE idowner = $idowner");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Clients</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title">Gestion des Clients</div>
                <a href="client_form.php" class="btn-add">+ Ajouter</a>
            </div>
            <div style="margin-bottom:20px;">
                <form method="GET" style="display:flex;gap:10px;">
                    <input type="text" name="search" placeholder="Rechercher par nom, téléphone, email, ville..." value="<?php echo $search; ?>" style="flex:1;padding:10px 16px;background:#15171f;border:1px solid #1a1d2e;border-radius:8px;color:#e2e8f0;font-size:14px;outline:none;">
                    <button type="submit" class="btn-add">Rechercher</button>
                    <a href="clients.php" class="btn-cancel" style="padding:10px 16px;display:flex;align-items:center;">Réinitialiser</a>
                </form>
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
                            <td><?php echo $row['idclient']; ?></td>
                            <td><?php echo $row['nomclient']; ?></td>
                            <td><?php echo $row['telephone']; ?></td>
                            <td><?php echo $row['email']; ?></td>
                            <td><?php echo $row['ville']; ?></td>
                            <td>
                                <a href="client_form.php?id=<?php echo $row['idclient']; ?>" class="btn-edit">Modifier</a>
                                <a href="clients.php?delete=<?php echo $row['idclient']; ?>" class="btn-delete" onclick="return confirm('Êtes-vous sûr?')">Supprimer</a>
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