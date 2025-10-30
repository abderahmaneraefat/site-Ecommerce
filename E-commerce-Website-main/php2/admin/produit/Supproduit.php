<?php
require_once "..\..\config\commandes.php";
require_once "..\..\config\connexion.php";


    $Reference = $_POST['id'];
    $lien = connectMaBasi();
    $sql = "DELETE FROM produit WHERE Reference = '$Reference'";
    mysqli_query($lien, $sql) or die('Erreur SQL !' . $sql . '<br>' . mysqli_error($lien));
    mysqli_close($lien);
    header("location:dataproduit.php");

?>
