<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];
$id = isset($_GET['id']) ? $_GET['id'] : null;
$intervention = null;

if($id){
    $result = mysqli_query($con, "SELECT * FROM intervention WHERE idintervention = $id AND idowner = $idowner");
    $intervention = mysqli_fetch_assoc($result);
}

$clients = mysqli_query($con, "SELECT * FROM client WHERE idowner = $idowner");
$voitures = mysqli_query($con, "SELECT v.*, c.nomclient FROM voiture v, client c WHERE v.idclient = c.idclient AND v.idowner = $idowner");
$services = mysqli_query($con, "SELECT * FROM service WHERE idowner = $idowner");
$employes = mysqli_query($con, "SELECT * FROM employe WHERE idowner = $idowner");
$agences = mysqli_query($con, "SELECT * FROM agence WHERE idowner = $idowner");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $idclient = $_POST['idclient'];
    $idvoiture = $_POST['idvoiture'];
    $idservice = $_POST['idservice'];
    $idemploye = $_POST['idemploye'];
    $idagence = $_POST['idagence'];
    $dateintervention = $_POST['dateintervention'];
    $statut = $_POST['statut'];

    // Handle photo upload
    $photo = $intervention ? $intervention['photo'] : '';
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $filename = 'intervention_' . time() . '.' . $ext;
        $uploadPath = 'assets/photos/' . $filename;
        if(move_uploaded_file($_FILES['photo']['tmp_name'], $uploadPath)){
            $photo = $uploadPath;
        }
    }

    if($id){
        mysqli_query($con, "UPDATE intervention SET idclient='$idclient', idvoiture='$idvoiture', idservice='$idservice', idemploye='$idemploye', idagence='$idagence', dateintervention='$dateintervention', statut='$statut', photo='$photo' WHERE idintervention=$id AND idowner=$idowner");
    } else {
        mysqli_query($con, "INSERT INTO intervention (idclient, idvoiture, idservice, idemploye, idagence, dateintervention, statut, photo, idowner) VALUES ('$idclient', '$idvoiture', '$idservice', '$idemploye', '$idagence', '$dateintervention', '$statut', '$photo', $idowner)");
    }
    header('Location: interventions.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Intervention</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title"><?php echo $id ? 'Modifier' : 'Ajouter'; ?> une Intervention</div>
            </div>
            <div class="form-container">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Client</label>
                        <select name="idclient">
                            <?php while($c = mysqli_fetch_assoc($clients)): ?>
                            <option value="<?php echo $c['idclient']; ?>" <?php echo ($intervention && $intervention['idclient'] == $c['idclient']) ? 'selected' : ''; ?>>
                                <?php echo $c['nomclient']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Voiture</label>
                        <select name="idvoiture">
                            <?php while($v = mysqli_fetch_assoc($voitures)): ?>
                            <option value="<?php echo $v['idvoiture']; ?>" <?php echo ($intervention && $intervention['idvoiture'] == $v['idvoiture']) ? 'selected' : ''; ?>>
                                <?php echo $v['immatriculation']; ?> - <?php echo $v['nomclient']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Service</label>
                        <select name="idservice">
                            <?php while($s = mysqli_fetch_assoc($services)): ?>
                            <option value="<?php echo $s['idservice']; ?>" <?php echo ($intervention && $intervention['idservice'] == $s['idservice']) ? 'selected' : ''; ?>>
                                <?php echo $s['nomservice']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Employé</label>
                        <select name="idemploye">
                            <?php while($e = mysqli_fetch_assoc($employes)): ?>
                            <option value="<?php echo $e['idemploye']; ?>" <?php echo ($intervention && $intervention['idemploye'] == $e['idemploye']) ? 'selected' : ''; ?>>
                                <?php echo $e['nom']; ?> <?php echo $e['prenom']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Agence</label>
                        <select name="idagence">
                            <?php while($a = mysqli_fetch_assoc($agences)): ?>
                            <option value="<?php echo $a['idagence']; ?>" <?php echo ($intervention && $intervention['idagence'] == $a['idagence']) ? 'selected' : ''; ?>>
                                <?php echo $a['nomagence']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="dateintervention" value="<?php echo $intervention ? $intervention['dateintervention'] : date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Statut</label>
                        <select name="statut">
                            <option value="En attente" <?php echo ($intervention && $intervention['statut'] == 'En attente') ? 'selected' : ''; ?>>En attente</option>
                            <option value="En cours" <?php echo ($intervention && $intervention['statut'] == 'En cours') ? 'selected' : ''; ?>>En cours</option>
                            <option value="Terminé" <?php echo ($intervention && $intervention['statut'] == 'Terminé') ? 'selected' : ''; ?>>Terminé</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Photo du véhicule</label>
                        <?php if($intervention && $intervention['photo']): ?>
                        <img src="<?php echo $intervention['photo']; ?>" style="width:150px;height:100px;object-fit:cover;border-radius:8px;margin-bottom:10px;display:block;">
                        <?php endif; ?>
                        <input type="file" name="photo" accept="image/*" style="color:#94a3b8;">
                    </div>
                    <button type="submit" class="btn-save"><?php echo $id ? 'Enregistrer' : 'Ajouter'; ?></button>
                    <a href="interventions.php" class="btn-cancel">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>