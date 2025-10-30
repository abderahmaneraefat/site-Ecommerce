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
    require_once "..\config\commandes.php";
    require_once "..\config\connexion.php";
    
    $msg = ""; // Initialize the variable to avoid undefined variable error
    if(isset($_POST['cnx']))
    {
        if(isset($_POST['nom']) && isset($_POST['prenom']) && isset($_POST['tel']) && isset($_POST['ville']) && isset($_POST['adresse']) && isset($_POST['email']) && isset($_POST['pwd']))    
        {   if(!empty($_POST['nom']) && !empty($_POST['prenom']) && !empty($_POST['tel']) && !empty($_POST['ville']) && !empty($_POST['adresse']) && !empty($_POST['email']) && !empty($_POST['pwd']))
            {
                $nom=$_POST['nom'];
                $prenom=$_POST['prenom'];
                $tel=$_POST['tel'];
                $ville=$_POST['ville'];
                $adr=$_POST['adresse'];
                $email=htmlspecialchars(strtolower($_POST['email']));
                $pwd=sha1($_POST['pwd']);
                creer_compte($nom,$prenom,$tel,$ville,$adr,$email,$pwd);

            }else{
                $msg="Veuillez remplir tous les champs !!";
            }
        }

    }
    ?>
    <!----------------------signup ------------------------------->
    <div class="container ">
        <form action="" method="post">
            <div class="row justify-content-center align-items-center">
                <div class="border border-primary rounded col-4 justify-content-center p-3" >
                    <div class="form-label">Nom</div>
                    <input type="text" name="nom" class="form-control">

                    <div class="form-label">Prenom</div>
                    <input type="text" name="prenom" class="form-control">

                    <div class="form-label">Telephone</div>
                    <input type="text" name="tel" class="form-control">

                    <div class="form-label">Ville</div>
                    <input type="text" name="ville" class="form-control">

                    <div class="form-label">Adresse</div>
                    <input type="text" name="adresse" class="form-control">

                    <div class="form-label">Email</div>
                    <input type="email" name="email" class="form-control">

                    <div class="form-label">Mot de passe</div>
                    <input type="password" name="pwd" class="form-control">

                    <br>
                    <input type="submit" value="Se connecter" name="cnx" class="btn btn-primary mt-3">

                    <div class="text-danger text-center p-2">
                        <?php
                        if(isset($msg))
                        {
                            echo $msg;
                        }
                        ?>
                    </div>
                </div>
            </div> 
        </form>
    </div>




</body>
</html>