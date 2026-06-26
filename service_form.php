<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];
$id = isset($_GET['id']) ? $_GET['id'] : null;
$service = null;

if($id){
    $result = mysqli_query($con, "SELECT * FROM service WHERE idservice = $id AND idowner = $idowner");
    $service = mysqli_fetch_assoc($result);
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nomservice = $_POST['nomservice'];
    $prix = $_POST['prix'];

    if($id){
        mysqli_query($con, "UPDATE service SET nomservice='$nomservice', prix='$prix' WHERE idservice=$id AND idowner=$idowner");
    } else {
        mysqli_query($con, "INSERT INTO service (nomservice, prix, idowner) VALUES ('$nomservice', '$prix', $idowner)");
    }
    header('Location: services.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Service</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title"><?php echo $id ? 'Modifier' : 'Ajouter'; ?> un Service</div>
            </div>
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label>Nom du service</label>
                        <input type="text" name="nomservice" value="<?php echo $service ? $service['nomservice'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Prix (DH)</label>
                        <input type="number" name="prix" value="<?php echo $service ? $service['prix'] : ''; ?>" required>
                    </div>
                    <button type="submit" class="btn-save"><?php echo $id ? 'Enregistrer' : 'Ajouter'; ?></button>
                    <a href="services.php" class="btn-cancel">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>