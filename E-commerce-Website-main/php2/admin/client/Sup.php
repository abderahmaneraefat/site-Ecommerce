<?php
require_once "..\..\config\commandes.php";
require_once "..\..\config\connexion.php";


    $reference = $_POST['id'];
    echo $reference ;
    $lien = connectMaBasi();
    $sql = "DELETE FROM client WHERE Id = '$reference'";
    mysqli_query($lien, $sql) or die('Erreur SQL !' . $sql . '<br>' . mysqli_error($lien));
    mysqli_close($lien);
    header("location:dataclient.php");

?>
