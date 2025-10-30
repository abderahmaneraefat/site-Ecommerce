<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier produit</title>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
<?php
require_once "..\..\config\commandes.php";
require_once "..\..\config\connexion.php";

if(isset($_POST["modifier"])){
    $ref = $_POST["ref"];
    $new_image = $_POST["new_image"];
    $new_price = $_POST["new_price"];
    $new_designation = $_POST["new_designation"];
    $new_category = $_POST["new_category"];
    $new_acquisition_price = $_POST["new_acquisition_price"];
    
    $conn = connectMaBasi();
    // Vérifier la connexion
    if ($conn->connect_error) {
        die("Erreur de connexion à la base de données : " . $conn->connect_error);
    }

    // Préparer et exécuter la requête
    $stmt = $conn->prepare("UPDATE Produit SET  Prix=?, Designation=?, Categorie=?, Prixacquisition=?, Img=? WHERE Reference=?");
    $stmt->bind_param("ssssds", $new_price, $new_designation, $new_category, $new_acquisition_price,$new_image, $ref);

    if ($stmt->execute() === TRUE) {
        header("location:dataproduit.php");
    } else {
        echo "Erreur lors de la modification du produit : " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
<div class="container">
    <form action="" method="post">
        <div class="row justify-content-center align-items-center">
            <div class="border border-primary rounded col-4 justify-content-center p-3">
                <div class="form-label">Reference</div>
                <input type="text" name="ref" class="form-control">

                <div class="form-label">Nouvelle image</div>
                <input type="text" name="new_image" class="form-control">

                <div class="form-label">Nouveau prix</div>
                <input type="text" name="new_price" class="form-control">

                <div class="form-label">Nouvelle désignation</div>
                <input type="text" name="new_designation" class="form-control">

                <div class="form-label">Nouvelle catégorie</div>
                <input type="text" name="new_category" class="form-control">

                <div class="form-label">Nouveau prix d'acquisition</div>
                <input type="text" name="new_acquisition_price" class="form-control">

                <br>
                <button class="btn btn-success mb-3" name="modifier">Modifier</button>

                <div class="text-danger text-center p-2">
                    <?php
                    // Afficher les éventuelles erreurs ici
                    ?>
                </div>
            </div>
        </div>
    </form>
</div>
</body>
</html>
