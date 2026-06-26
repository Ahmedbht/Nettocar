<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];
$id = isset($_GET['id']) ? $_GET['id'] : null;
$promotion = null;

if($id){
    $result = mysqli_query($con, "SELECT * FROM promotion WHERE idpromo = $id AND idowner = $idowner");
    $promotion = mysqli_fetch_assoc($result);
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $description = $_POST['description'];
    $nbvisites = $_POST['nbvisites'];
    $remise = $_POST['remise'];

    if($id){
        mysqli_query($con, "UPDATE promotion SET description='$description', nbvisites='$nbvisites', remise='$remise' WHERE idpromo=$id AND idowner=$idowner");
    } else {
        mysqli_query($con, "INSERT INTO promotion (description, nbvisites, remise, idowner) VALUES ('$description', '$nbvisites', '$remise', $idowner)");
    }
    header('Location: promotions.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Promotion</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title"><?php echo $id ? 'Modifier' : 'Ajouter'; ?> une Promotion</div>
            </div>
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label>Description</label>
                        <input type="text" name="description" value="<?php echo $promotion ? $promotion['description'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Nombre de visites</label>
                        <input type="number" name="nbvisites" value="<?php echo $promotion ? $promotion['nbvisites'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Remise (%)</label>
                        <input type="number" name="remise" value="<?php echo $promotion ? $promotion['remise'] : ''; ?>" required>
                    </div>
                    <button type="submit" class="btn-save"><?php echo $id ? 'Enregistrer' : 'Ajouter'; ?></button>
                    <a href="promotions.php" class="btn-cancel">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>