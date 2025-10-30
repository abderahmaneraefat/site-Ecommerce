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

if(isset($_POST['ajout']))
{
    if(isset($_POST['reference']) && isset($_POST['prix']) && isset($_POST['designation']) && isset($_POST['categorie']) && isset($_POST['prixacquisition']) && isset($_POST['img']))
    {
        if(!empty($_POST['reference']) && !empty($_POST['prix']) && !empty($_POST['designation']) && !empty($_POST['categorie']) && !empty($_POST['prixacquisition']) && !empty($_POST['img']))
        {
            $reference=$_POST['reference'];
            $prix=$_POST['prix'];
            $designation=$_POST['designation'];
            $categorie=$_POST['categorie'];
            $prixacquisition=$_POST['prixacquisition'];
            $img=$_POST['img'];

            ajouter_pd($reference, $prix, $designation, $categorie, $prixacquisition, $img);
            header("location:dataproduit.php");
        }
    }

} 
?>
<div class="container ">
    <form action="" method="post">
        <div class="row justify-content-center align-items-center">
            <div class="border border-primary rounded col-4 justify-content-center p-3" >

                <div class="form-label">Reference</div>
                <input type="text" name="reference" class="form-control">

                <div class="form-label">Prix</div>
                <input type="number" name="prix" class="form-control">

                <div class="form-label">Designation</div>
                <input type="text" name="designation" class="form-control">

                <div class="form-label">Categorie</div>
                <input type="text" name="categorie" class="form-control">

                <div class="form-label">Prix Acquisition</div>
                <input type="number" name="prixacquisition" class="form-control">

                <div class="form-label">Image URL</div>
                <input type="text" name="img" class="form-control">

                <br>
                <button class="btn btn-success mb-3" name="ajout">Add new product</button> 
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
