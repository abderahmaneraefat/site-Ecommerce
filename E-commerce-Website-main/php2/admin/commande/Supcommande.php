<?php
require_once "..\..\config\commandes.php";
require_once "..\..\config\connexion.php";


    $Num = $_POST['id'];
    $lien = connectMaBasi();
    $sql = "DELETE FROM commande WHERE Num = '$Num'";
    mysqli_query($lien, $sql) or die('Erreur SQL !' . $sql . '<br>' . mysqli_error($lien));
    mysqli_close($lien);
    header("location:dataligne.php");

?>
