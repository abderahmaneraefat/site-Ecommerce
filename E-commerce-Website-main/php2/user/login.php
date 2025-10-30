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
        if(isset($_POST['email']) && isset($_POST['pwd']))    
        {   if(!empty($_POST['email']) && !empty($_POST['pwd']))
            {

                $email=htmlspecialchars(strtolower($_POST['email']));
                $pwd=sha1($_POST['pwd']);
                connexion($email,$pwd);

            }else{
                $msg="Veuillez remplir tous les champs !!";
            }
        }

    }
    ?>
    <!----------------------log in ------------------------------->
    <div class="container ">
        <form action="login.php" method="post">
            <div class="row justify-content-center align-items-center">
                <div class="border border-primary rounded col-4 justify-content-center p-3" >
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