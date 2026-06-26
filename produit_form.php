<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];
$id = isset($_GET['id']) ? $_GET['id'] : null;
$produit = null;

if($id){
    $result = mysqli_query($con, "SELECT * FROM produit WHERE idproduit = $id AND idowner = $idowner");
    $produit = mysqli_fetch_assoc($result);
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nomproduit = $_POST['nomproduit'];
    $quantite = $_POST['quantite'];
    $seuilalerte = $_POST['seuilalerte'];

    if($id){
        mysqli_query($con, "UPDATE produit SET nomproduit='$nomproduit', quantite='$quantite', seuilalerte='$seuilalerte' WHERE idproduit=$id AND idowner=$idowner");
    } else {
        mysqli_query($con, "INSERT INTO produit (nomproduit, quantite, seuilalerte, idowner) VALUES ('$nomproduit', '$quantite', '$seuilalerte', $idowner)");
    }
    header('Location: produits.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Produit</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title"><?php echo $id ? 'Modifier' : 'Ajouter'; ?> un Produit</div>
            </div>
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label>Nom du produit</label>
                        <input type="text" name="nomproduit" value="<?php echo $produit ? $produit['nomproduit'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Quantité</label>
                        <input type="number" name="quantite" value="<?php echo $produit ? $produit['quantite'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Seuil d'alerte</label>
                        <input type="number" name="seuilalerte" value="<?php echo $produit ? $produit['seuilalerte'] : ''; ?>" required>
                    </div>
                    <button type="submit" class="btn-save"><?php echo $id ? 'Enregistrer' : 'Ajouter'; ?></button>
                    <a href="produits.php" class="btn-cancel">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>