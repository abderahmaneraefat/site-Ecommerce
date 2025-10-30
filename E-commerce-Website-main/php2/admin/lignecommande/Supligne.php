<?php
require_once "..\..\config\commandes.php";
require_once "..\..\config\connexion.php";


    $reference = $_POST['id'];
    $lien = connectMaBasi();
    $sql = "DELETE FROM lignedecommande WHERE refprodu = '$reference'";
    mysqli_query($lien, $sql) or die('Erreur SQL !' . $sql . '<br>' . mysqli_error($lien));
    mysqli_close($lien);
    header("location:dataligne.php");

?>
