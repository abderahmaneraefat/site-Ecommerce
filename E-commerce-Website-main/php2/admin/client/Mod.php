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
    
    if(isset($_POST['modifier']))
    {
        if(isset($_POST['id']) && isset($_POST['nom']) || isset($_POST['prenom']) || isset($_POST['tel']) || isset($_POST['ville']) || isset($_POST['adr']) || isset($_POST['email']) || isset($_POST['password']))    
        {   if(!empty($_POST['id'])  ||!empty($_POST['nom']) || !empty($_POST['prenom']) || !empty($_POST['tel']) || !empty($_POST['ville']) || !empty($_POST['adr']) || !empty($_POST['email']) || !empty($_POST['password'] ))
            {
                $id=$_POST['id'];
                $nom=$_POST['nom'];
                $prenom=$_POST['prenom'];
                $tel=$_POST['tel'];
                $ville=$_POST['ville'];
                $adr=$_POST['adr'];
                $email=htmlspecialchars(strtolower($_POST['email']));
                $pwd=sha1($_POST['password']);
                 
                 maj_clnt($id, $nom, $prenom, $tel, $ville, $adr, $email, $pwd);
                 header("location:dataclient.php");
              

    


            }
        }

    } 
    ?>
    <!----------------------signup ------------------------------->
    <div class="container ">
        <form action="Mod.php" method="post">
            <div class="row justify-content-center align-items-center">
                <div class="border border-primary rounded col-4 justify-content-center p-3" >
                    <div class="form-label">id</div>
                    <input type="text" name="id" class="form-control">

                    <div class="form-label">nom</div>
                    <input type="text" name="nom" class="form-control">

                    <div class="form-label">prenom</div>
                    <input type="text" name="prenom" class="form-control">

                    <div class="form-label">tel</div>
                    <input type="number" name="tel" class="form-control">

                    <div class="form-label">ville</div>
                    <input type="text" name="ville" class="form-control">

                    <div class="form-label">adresse</div>
                    <input type="text" name="adr" class="form-control">

                    <div class="form-label">Email</div>
                    <input type="Email" name="email" class="form-control">

                    <div class="form-label">password</div>
                    <input type="password" name="password" class="form-control">

                    <br>
                     <button class="btn btn-success mb-3" name="modifier">modifier</button>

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