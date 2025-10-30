<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creat account </title>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
<?php
require_once "..\..\config\commandes.php";
require_once "..\..\config\connexion.php"; 


    $reference = $_POST['id'];
    if(isset($_POST['modifier'])) {
        $numcommande=$_POST['numcmd'];
        $quantite=$_POST['quantite'];
                 
        $lien = connectMaBasi();
        $sql = "UPDATE lignedecommande SET numcmd = '$numcommande', quantite = '$quantite' WHERE refprodu = $reference";
        mysqli_query($lien, $sql) or die('Erreur SQL !' . $sql . '<br>' . mysqli_error($lien));
        mysqli_close($lien);
        header("location:dataproduit.php");
    }
 
?>

    <!----------------------signup ------------------------------->
    <div class="container">
    <form action="" method="post">
        <div class="row justify-content-center align-items-center">
            <div class="border border-primary rounded col-4 justify-content-center p-3">
                

                <div class="form-label">numcommande</div>
                <input type="text" name="numcmd" class="form-control">

                <div class="form-label">quantite</div>
                <input type="text" name="quantite" class="form-control">

                <br>
                <button class="btn btn-success mb-3" name="modifier">Modifier</button>

                <div class="text-danger text-center p-2">
                    <?php
                    
                    ?>
                </div>
            </div>
        </div>
    </form>
</div>
</body>
</html>
