<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];
$id = isset($_GET['id']) ? $_GET['id'] : null;
$fournisseur = null;

if($id){
    $result = mysqli_query($con, "SELECT * FROM fournisseur WHERE idfournisseur = $id AND idowner = $idowner");
    $fournisseur = mysqli_fetch_assoc($result);
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nomfournisseur = $_POST['nomfournisseur'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];
    $ville = $_POST['ville'];

    if($id){
        mysqli_query($con, "UPDATE fournisseur SET nomfournisseur='$nomfournisseur', telephone='$telephone', email='$email', ville='$ville' WHERE idfournisseur=$id AND idowner=$idowner");
    } else {
        mysqli_query($con, "INSERT INTO fournisseur (nomfournisseur, telephone, email, ville, idowner) VALUES ('$nomfournisseur', '$telephone', '$email', '$ville', $idowner)");
    }
    header('Location: fournisseurs.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Fournisseur</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title"><?php echo $id ? 'Modifier' : 'Ajouter'; ?> un Fournisseur</div>
            </div>
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label>Nom du fournisseur</label>
                        <input type="text" name="nomfournisseur" value="<?php echo $fournisseur ? $fournisseur['nomfournisseur'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="text" name="telephone" value="<?php echo $fournisseur ? $fournisseur['telephone'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo $fournisseur ? $fournisseur['email'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Ville</label>
                        <input type="text" name="ville" value="<?php echo $fournisseur ? $fournisseur['ville'] : ''; ?>">
                    </div>
                    <button type="submit" class="btn-save"><?php echo $id ? 'Enregistrer' : 'Ajouter'; ?></button>
                    <a href="fournisseurs.php" class="btn-cancel">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>