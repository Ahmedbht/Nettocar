<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];

$params = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM parametres WHERE idowner = $idowner LIMIT 1"));

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nomSociete = $_POST['nomSociete'];
    $adresse = $_POST['adresse'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];
    $ville = $_POST['ville'];

    if($params){
        mysqli_query($con, "UPDATE parametres SET nomSociete='$nomSociete', adresse='$adresse', telephone='$telephone', email='$email', ville='$ville' WHERE idowner=$idowner");
    } else {
        mysqli_query($con, "INSERT INTO parametres (nomSociete, adresse, telephone, email, ville, idowner) VALUES ('$nomSociete', '$adresse', '$telephone', '$email', '$ville', $idowner)");
    }
    header('Location: parametres.php?success=1');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Paramètres</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title">Paramètres</div>
            </div>

            <?php if(isset($_GET['success'])): ?>
                <div class="success">Paramètres enregistrés avec succès!</div>
            <?php endif; ?>

            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label>Nom de la société</label>
                        <input type="text" name="nomSociete" value="<?php echo $params ? $params['nomSociete'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Adresse</label>
                        <input type="text" name="adresse" value="<?php echo $params ? $params['adresse'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="text" name="telephone" value="<?php echo $params ? $params['telephone'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo $params ? $params['email'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Ville</label>
                        <input type="text" name="ville" value="<?php echo $params ? $params['ville'] : ''; ?>">
                    </div>
                    <button type="submit" class="btn-save">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>