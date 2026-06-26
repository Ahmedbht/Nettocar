<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];
$id = isset($_GET['id']) ? $_GET['id'] : null;
$abonnement = null;

if($id){
    $result = mysqli_query($con, "SELECT * FROM abonnement WHERE idabonnement = $id AND idowner = $idowner");
    $abonnement = mysqli_fetch_assoc($result);
}

$clients = mysqli_query($con, "SELECT * FROM client WHERE idowner = $idowner");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $idclient = $_POST['idclient'];
    $typeabonnement = $_POST['typeabonnement'];
    $prix = $_POST['prix'];
    $nblavages = $_POST['typeabonnement'] == 'Annuel' ? -1 : $_POST['nblavages'];
    $datedebut = $_POST['datedebut'];
    $datefin = $_POST['datefin'];
    $statut = $_POST['statut'];

    if($id){
        mysqli_query($con, "UPDATE abonnement SET idclient='$idclient', typeabonnement='$typeabonnement', prix='$prix', nblavages='$nblavages', datedebut='$datedebut', datefin='$datefin', statut='$statut' WHERE idabonnement=$id AND idowner=$idowner");
    } else {
        mysqli_query($con, "INSERT INTO abonnement (idclient, typeabonnement, prix, nblavages, datedebut, datefin, statut, idowner) VALUES ('$idclient', '$typeabonnement', '$prix', '$nblavages', '$datedebut', '$datefin', '$statut', $idowner)");
    }
    header('Location: abonnements.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Abonnement</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title"><?php echo $id ? 'Modifier' : 'Ajouter'; ?> un Abonnement</div>
            </div>
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label>Client</label>
                        <select name="idclient">
                            <?php while($c = mysqli_fetch_assoc($clients)): ?>
                            <option value="<?php echo $c['idclient']; ?>" <?php echo ($abonnement && $abonnement['idclient'] == $c['idclient']) ? 'selected' : ''; ?>>
                                <?php echo $c['nomclient']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Type</label>
                        <select name="typeabonnement">
                            <option value="Mensuel" <?php echo ($abonnement && $abonnement['typeabonnement'] == 'Mensuel') ? 'selected' : ''; ?>>Mensuel</option>
                            <option value="VIP" <?php echo ($abonnement && $abonnement['typeabonnement'] == 'VIP') ? 'selected' : ''; ?>>VIP</option>
                            <option value="Annuel" <?php echo ($abonnement && $abonnement['typeabonnement'] == 'Annuel') ? 'selected' : ''; ?>>Annuel (Illimité)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Prix (DH)</label>
                        <input type="number" name="prix" value="<?php echo $abonnement ? $abonnement['prix'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Nb Lavages (laisser vide si Annuel)</label>
                        <input type="number" name="nblavages" value="<?php echo ($abonnement && $abonnement['nblavages'] != -1) ? $abonnement['nblavages'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Date début</label>
                        <input type="date" name="datedebut" value="<?php echo $abonnement ? $abonnement['datedebut'] : date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Date fin</label>
                        <input type="date" name="datefin" value="<?php echo $abonnement ? $abonnement['datefin'] : ''; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Statut</label>
                        <select name="statut">
                            <option value="Actif" <?php echo ($abonnement && $abonnement['statut'] == 'Actif') ? 'selected' : ''; ?>>Actif</option>
                            <option value="Expiré" <?php echo ($abonnement && $abonnement['statut'] == 'Expiré') ? 'selected' : ''; ?>>Expiré</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-save"><?php echo $id ? 'Enregistrer' : 'Ajouter'; ?></button>
                    <a href="abonnements.php" class="btn-cancel">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>