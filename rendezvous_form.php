<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];
$id = isset($_GET['id']) ? $_GET['id'] : null;
$rdv = null;

if($id){
    $result = mysqli_query($con, "SELECT * FROM rendezvous WHERE id = $id AND idowner = $idowner");
    $rdv = mysqli_fetch_assoc($result);
}

$clients = mysqli_query($con, "SELECT * FROM client WHERE idowner = $idowner");
$services = mysqli_query($con, "SELECT * FROM service WHERE idowner = $idowner");
$employes = mysqli_query($con, "SELECT * FROM employe WHERE idowner = $idowner");
$agences = mysqli_query($con, "SELECT * FROM agence WHERE idowner = $idowner");

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $idclient = $_POST['idclient'];
    $idservice = $_POST['idservice'];
    $idemploye = $_POST['idemploye'];
    $idagence = $_POST['idagence'];
    $date_rdv = $_POST['date_rdv'];
    $heure_rdv = $_POST['heure_rdv'];
    $statut = $_POST['statut'];
    $notes = $_POST['notes'];

    if($id){
        mysqli_query($con, "UPDATE rendezvous SET idclient='$idclient', idservice='$idservice', idemploye='$idemploye', idagence='$idagence', date_rdv='$date_rdv', heure_rdv='$heure_rdv', statut='$statut', notes='$notes' WHERE id=$id AND idowner=$idowner");
    } else {
        mysqli_query($con, "INSERT INTO rendezvous (idclient, idservice, idemploye, idagence, date_rdv, heure_rdv, statut, notes, idowner) VALUES ('$idclient', '$idservice', '$idemploye', '$idagence', '$date_rdv', '$heure_rdv', '$statut', '$notes', $idowner)");
    }
    header('Location: rendezvous.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Rendez-vous</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title"><?php echo $id ? 'Modifier' : 'Ajouter'; ?> un Rendez-vous</div>
            </div>
            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label>Client</label>
                        <select name="idclient">
                            <?php while($c = mysqli_fetch_assoc($clients)): ?>
                            <option value="<?php echo $c['idclient']; ?>" <?php echo ($rdv && $rdv['idclient'] == $c['idclient']) ? 'selected' : ''; ?>>
                                <?php echo $c['nomclient']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Service</label>
                        <select name="idservice">
                            <?php while($s = mysqli_fetch_assoc($services)): ?>
                            <option value="<?php echo $s['idservice']; ?>" <?php echo ($rdv && $rdv['idservice'] == $s['idservice']) ? 'selected' : ''; ?>>
                                <?php echo $s['nomservice']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Employé</label>
                        <select name="idemploye">
                            <?php while($e = mysqli_fetch_assoc($employes)): ?>
                            <option value="<?php echo $e['idemploye']; ?>" <?php echo ($rdv && $rdv['idemploye'] == $e['idemploye']) ? 'selected' : ''; ?>>
                                <?php echo $e['nom']; ?> <?php echo $e['prenom']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Agence</label>
                        <select name="idagence">
                            <?php while($a = mysqli_fetch_assoc($agences)): ?>
                            <option value="<?php echo $a['idagence']; ?>" <?php echo ($rdv && $rdv['idagence'] == $a['idagence']) ? 'selected' : ''; ?>>
                                <?php echo $a['nomagence']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="date_rdv" value="<?php echo $rdv ? $rdv['date_rdv'] : date('Y-m-d'); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Heure</label>
                        <input type="time" name="heure_rdv" value="<?php echo $rdv ? $rdv['heure_rdv'] : '09:00'; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Statut</label>
                        <select name="statut">
                            <option value="En attente" <?php echo ($rdv && $rdv['statut'] == 'En attente') ? 'selected' : ''; ?>>En attente</option>
                            <option value="Confirmé" <?php echo ($rdv && $rdv['statut'] == 'Confirmé') ? 'selected' : ''; ?>>Confirmé</option>
                            <option value="Annulé" <?php echo ($rdv && $rdv['statut'] == 'Annulé') ? 'selected' : ''; ?>>Annulé</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Notes</label>
                        <textarea name="notes" rows="3" style="width:100%;padding:12px 16px;background:#15171f;border:1px solid #1a1d2e;border-radius:8px;color:#e2e8f0;font-size:14px;outline:none;"><?php echo $rdv ? $rdv['notes'] : ''; ?></textarea>
                    </div>
                    <button type="submit" class="btn-save"><?php echo $id ? 'Enregistrer' : 'Ajouter'; ?></button>
                    <a href="rendezvous.php" class="btn-cancel">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>