<?php
session_start();
require_once 'config.php';

$idclient = isset($_GET['idclient']) ? $_GET['idclient'] : 0;

$result = mysqli_query($con, "SELECT * FROM abonnement WHERE idclient = $idclient AND statut = 'Actif' AND datefin >= CURDATE()");
$abo = mysqli_fetch_assoc($result);

if($abo){
    echo json_encode(array(
        'hasAbonnement' => true,
        'type' => $abo['typeabonnement'],
        'nblavages' => $abo['nblavages'] == -1 ? 'Illimite' : $abo['nblavages']
    ));
} else {
    echo json_encode(array('hasAbonnement' => false));
}
?>