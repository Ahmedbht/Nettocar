<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];
$id = isset($_GET['id']) ? $_GET['id'] : null;
$agence = null;

if($id){
    $result = mysqli_query($con, "SELECT * FROM agence WHERE idagence = $id AND idowner = $idowner");
    $agence = mysqli_fetch_assoc($result);
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nomagence = $_POST['nomagence'];
    $adresse = $_POST['adresse'];
    $telephone = $_POST['telephone'];
    $responsable = $_POST['responsable'];

    if($id){
        mysqli_query($con, "UPDATE agence SET nomagence='$nomagence', adresse='$adresse', telephone='$telephone', responsable='$responsable' WHERE idagence=$id AND idowner=$idowner");
    } else {
        mysqli_query($con, "INSERT INTO agence (nomagence, adresse, telephone, responsable, idowner) VALUES ('$nomagence', '$adresse', '$telephone', '$responsable', $idowner)");
    }
    header('Location: agences.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Agence</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title"><?php echo $id ? 'Modifier' : 'Ajouter'; ?> une Agence</div>
            </div>
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label>Nom de l'agence</label>
                        <input type="text" name="nomagence" value="<?php echo $agence ? $agence['nomagence'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Adresse</label>
                        <input type="text" name="adresse" value="<?php echo $agence ? $agence['adresse'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="text" name="telephone" value="<?php echo $agence ? $agence['telephone'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Responsable</label>
                        <input type="text" name="responsable" value="<?php echo $agence ? $agence['responsable'] : ''; ?>">
                    </div>
                    <button type="submit" class="btn-save"><?php echo $id ? 'Enregistrer' : 'Ajouter'; ?></button>
                    <a href="agences.php" class="btn-cancel">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>