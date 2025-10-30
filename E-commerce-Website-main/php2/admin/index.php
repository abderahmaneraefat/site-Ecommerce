<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin</title>
</head>
<body>

    <form action="" method="post" >
        <fieldset>
            <legend><h2>Modifier La Base de donner : <i>Produit</i></h2>  </legend>
            <table>
                <tr>
                    <td>Reference : </td>
                    <td><input type="text" name="ref"></td>
                </tr>
                <tr>
                    <td>Prix : </td>
                    <td><input type="text" name="prix"></td>
                </tr>
                <tr>
                    <td>Designation : </td>
                    <td><input type="text" name="des"></td>
                </tr>
                <tr>
                    <td>Categorie : </td>
                    <td><select name="categorie">
                    <option value="">--- Choose a Categorie ---</option>
                        <option value="Vetement">Vetement</option>
                        <option value="Homme">Homme</option>
                        <option value="Femme">Femme</option>
                    </select></td>
                </tr>
                <tr>
                    <td>Prix d'acquisition : </td>
                    <td><input type="text" name="prix_ac"></td>
                </tr>
            </table>
            <br>
            <input type="submit" name="ajout" value="Ajouter">
            <input type="submit" name="supp" value="Supprimer">
            <input type="submit" name="maj" value="Mise a jour">
        </fieldset>
    </form>

    <?php
        include_once "..\config\commandes.php";




        if(isset($_POST['ajout']))
        {
            if(isset($_POST['ref']) && isset($_POST['prix']) && isset($_POST['des']) && isset($_POST['categorie']) && isset($_POST['prix_ac']))
            {
                $ref=$_POST['ref'];
                $prix=$_POST['prix'];
                $des=$_POST['des'];
                $cat=$_POST['categorie'];
                $prix_ac=$_POST['prix_ac'];
    
                ajouter_pd($ref,$prix,$des,$cat,$prix_ac);
            }

        }
        elseif(isset($_POST['supp']))
        {
            $r=$_POST['ref'];
            if(isset($_POST['ref']))
            {
                supprimer_pd($r);
            }
        }
        elseif(isset($_POST['maj']))
        {
            if(isset($_POST['ref']))
            {
                $ref=$_POST['ref'];
                $prix=$_POST['prix'];
                $des=$_POST['des'];
                $cat=$_POST['categorie'];
                $prix_ac=$_POST['prix_ac'];

                maj_pd($ref,$prix,$des,$cat,$prix_ac);
            }
            

        }




    ?>

    
</body>
</html>

