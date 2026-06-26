<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];
$id = isset($_GET['id']) ? $_GET['id'] : null;
$employe = null;

if($id){
    $result = mysqli_query($con, "SELECT * FROM employe WHERE idemploye = $id AND idowner = $idowner");
    $employe = mysqli_fetch_assoc($result);
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $poste = $_POST['poste'];
    $salaire = $_POST['salaire'];

    if($id){
        mysqli_query($con, "UPDATE employe SET nom='$nom', prenom='$prenom', poste='$poste', salaire='$salaire' WHERE idemploye=$id AND idowner=$idowner");
    } else {
        mysqli_query($con, "INSERT INTO employe (nom, prenom, poste, salaire, idowner) VALUES ('$nom', '$prenom', '$poste', '$salaire', $idowner)");
    }
    header('Location: employes.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Employé</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title"><?php echo $id ? 'Modifier' : 'Ajouter'; ?> un Employé</div>
            </div>
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label>Nom</label>
                        <input type="text" name="nom" value="<?php echo $employe ? $employe['nom'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Prénom</label>
                        <input type="text" name="prenom" value="<?php echo $employe ? $employe['prenom'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Poste</label>
                        <input type="text" name="poste" value="<?php echo $employe ? $employe['poste'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Salaire (DH)</label>
                        <input type="number" name="salaire" value="<?php echo $employe ? $employe['salaire'] : ''; ?>">
                    </div>
                    <button type="submit" class="btn-save"><?php echo $id ? 'Enregistrer' : 'Ajouter'; ?></button>
                    <a href="employes.php" class="btn-cancel">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>