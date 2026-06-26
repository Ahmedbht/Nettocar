<?php
session_start();
if(!isset($_SESSION['user'])){ header('Location: index.php'); exit(); }
require_once 'config.php';

$idowner = $_SESSION['idowner'];

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $idproduit = $_POST['idproduit'];
    $typemouvement = $_POST['typemouvement'];
    $quantite = $_POST['quantite'];
    $datemouvement = $_POST['datemouvement'];

    mysqli_query($con, "INSERT INTO stock (idproduit, typemouvement, quantite, datemouvement, idowner) VALUES ('$idproduit', '$typemouvement', '$quantite', '$datemouvement', $idowner)");

    if($typemouvement == 'Entrée'){
        mysqli_query($con, "UPDATE produit SET quantite = quantite + $quantite WHERE idproduit = $idproduit AND idowner = $idowner");
    } else {
        mysqli_query($con, "UPDATE produit SET quantite = quantite - $quantite WHERE idproduit = $idproduit AND idowner = $idowner");
    }

    header('Location: stock.php');
    exit();
}

$mouvements = mysqli_query($con, "SELECT s.*, p.nomproduit, p.quantite as stock_actuel FROM stock s, produit p WHERE s.idproduit = p.idproduit AND s.idowner = $idowner ORDER BY s.datemouvement DESC");
$produits = mysqli_query($con, "SELECT * FROM produit WHERE idowner = $idowner");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NETTOCAR - Stock</title>
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="layout">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main">
            <div class="page-header">
                <div class="page-title">Gestion du Stock</div>
            </div>

            <div class="form-container" style="margin-bottom:24px;">
                <h3 style="color:#ff8c00;margin-bottom:20px;">Ajouter un mouvement</h3>
                <form method="POST" style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;align-items:end;">
                    <div class="form-group" style="margin:0;">
                        <label>Produit</label>
                        <select name="idproduit">
                            <?php while($p = mysqli_fetch_assoc($produits)): ?>
                            <option value="<?php echo $p['idproduit']; ?>"><?php echo $p['nomproduit']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label>Type</label>
                        <select name="typemouvement">
                            <option value="Entrée">Entrée</option>
                            <option value="Sortie">Sortie</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label>Quantité</label>
                        <input type="number" name="quantite" required>
                    </div>
                    <div class="form-group" style="margin:0;">
                        <label>Date</label>
                        <input type="date" name="datemouvement" value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <button type="submit" class="btn-save" style="grid-column:span 4;">Ajouter mouvement</button>
                </form>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Produit</th>
                            <th>Type</th>
                            <th>Quantité</th>
                            <th>Date</th>
                            <th>Stock actuel</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($mouvements)): ?>
                        <tr>
                            <td><?php echo $row['idstock']; ?></td>
                            <td><?php echo $row['nomproduit']; ?></td>
                            <td>
                                <span style="color:<?php echo $row['typemouvement'] == 'Entrée' ? '#4ade80' : '#ff4444'; ?>;font-weight:600;">
                                    <?php echo $row['typemouvement']; ?>
                                </span>
                            </td>
                            <td><?php echo $row['quantite']; ?></td>
                            <td><?php echo $row['datemouvement']; ?></td>
                            <td><?php echo $row['stock_actuel']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>