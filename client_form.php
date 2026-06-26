<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];
$id = isset($_GET['id']) ? $_GET['id'] : null;
$client = null;

if($id){
    $result = mysqli_query($con, "SELECT * FROM client WHERE idclient = $id AND idowner = $idowner");
    $client = mysqli_fetch_assoc($result);
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nomclient = $_POST['nomclient'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];
    $ville = $_POST['ville'];

    if($id){
        mysqli_query($con, "UPDATE client SET nomclient='$nomclient', telephone='$telephone', email='$email', ville='$ville' WHERE idclient=$id AND idowner=$idowner");
    } else {
        mysqli_query($con, "INSERT INTO client (nomclient, telephone, email, ville, idowner) VALUES ('$nomclient', '$telephone', '$email', '$ville', $idowner)");
    }
    header('Location: clients.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Client</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title"><?php echo $id ? 'Modifier' : 'Ajouter'; ?> un Client</div>
            </div>
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label>Nom du client</label>
                        <input type="text" name="nomclient" value="<?php echo $client ? $client['nomclient'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="text" name="telephone" value="<?php echo $client ? $client['telephone'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo $client ? $client['email'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Ville</label>
                        <input type="text" name="ville" value="<?php echo $client ? $client['ville'] : ''; ?>">
                    </div>
                    <button type="submit" class="btn-save"><?php echo $id ? 'Enregistrer' : 'Ajouter'; ?></button>
                    <a href="clients.php" class="btn-cancel">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>