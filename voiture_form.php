<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];
$id = isset($_GET['id']) ? $_GET['id'] : null;
$voiture = null;

if($id){
    $result = mysqli_query($con, "SELECT * FROM voiture WHERE idvoiture = $id AND idowner = $idowner");
    $voiture = mysqli_fetch_assoc($result);
}

$clients = mysqli_query($con, "SELECT * FROM client WHERE idowner = $idowner");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $idclient = $_POST['idclient'];
    $immatriculation = $_POST['immatriculation'];
    $marque = $_POST['marque'];
    $modele = $_POST['modele'];
    $couleur = $_POST['couleur'];

    $photo = $voiture ? $voiture['photo'] : '';
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $filename = 'voiture_' . time() . '.' . $ext;
        $uploadPath = 'assets/photos/' . $filename;
        if(move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath)){
            $photo = $uploadPath;
        }
    }

    if($id){
        mysqli_query($con, "UPDATE voiture SET idclient='$idclient', immatriculation='$immatriculation', marque='$marque', modele='$modele', couleur='$couleur', photo='$photo' WHERE idvoiture=$id AND idowner=$idowner");
    } else {
        mysqli_query($con, "INSERT INTO voiture (idclient, immatriculation, marque, modele, couleur, photo, idowner) VALUES ('$idclient', '$immatriculation', '$marque', '$modele', '$couleur', '$photo', $idowner)");
    }
    header('Location: voitures.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Voiture</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title"><?php echo $id ? 'Modifier' : 'Ajouter'; ?> une Voiture</div>
            </div>
            <div class="form-container">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Client</label>
                        <select name="idclient">
                            <?php while($c = mysqli_fetch_assoc($clients)): ?>
                            <option value="<?php echo $c['idclient']; ?>" <?php echo ($voiture && $voiture['idclient'] == $c['idclient']) ? 'selected' : ''; ?>>
                                <?php echo $c['nomclient']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Immatriculation</label>
                        <input type="text" name="immatriculation" value="<?php echo $voiture ? $voiture['immatriculation'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Marque</label>
                        <input type="text" name="marque" value="<?php echo $voiture ? $voiture['marque'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Modèle</label>
                        <input type="text" name="modele" value="<?php echo $voiture ? $voiture['modele'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Couleur</label>
                        <input type="text" name="couleur" value="<?php echo $voiture ? $voiture['couleur'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Photo du véhicule</label>
                        <?php if($voiture && $voiture['photo']): ?>
                        <img src="<?php echo $voiture['photo']; ?>" style="width:150px;height:100px;object-fit:cover;border-radius:8px;margin-bottom:10px;display:block;">
                        <?php endif; ?>
                        <input type="file" name="photo" accept="image/*" style="color:#94a3b8;">
                    </div>
                    <button type="submit" class="btn-save"><?php echo $id ? 'Enregistrer' : 'Ajouter'; ?></button>
                    <a href="voitures.php" class="btn-cancel">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>