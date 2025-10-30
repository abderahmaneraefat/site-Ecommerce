<?php
    require_once "connexion.php";
    function ajouter_pd($reference, $prix, $designation, $categorie, $prixacquisition, $img)
    {
        $lien = connectMaBasi();
        $sql = "INSERT INTO produit (Reference, Prix, Designation, Categorie, Prixacquisition, Img) VALUES ('$reference', '$prix', '$designation', '$categorie', '$prixacquisition', '$img')";
        mysqli_query($lien, $sql) or die('Erreur SQL !' . $sql . '<br>' . mysqli_error($lien));
        mysqli_close($lien);
    }
    

    function supprimer_pd($Reference)
    {
        $lien=connectMaBasi();
        $sql="delete from produit where Reference = $Reference ";
        mysqli_query($lien,$sql)or die('Erreur SQL !'.$sql.'<br>'.mysqli_error($lien));
        mysqli_close($lien);
    }

    function maj_pd($Reference, $Prix, $Designation, $Categorie, $Prixacquisition, $Img)
    {
        $lien = connectMaBasi();
        $sql = "UPDATE produit SET Prix = '$Prix', Designation = '$Designation', Categorie = '$Categorie', Prixacquisition = '$Prixacquisition', Img = '$Img' WHERE Reference = '$Reference'";
        mysqli_query($lien, $sql) or die('Erreur SQL !' . $sql . '<br>' . mysqli_error($lien));
        mysqli_close($lien);
    }
    
////////////////////////////////////////////////////////////////////////////////////////////////////

    function afficher_from_db_client()
    {
        $lien=connectMaBasi();
        $sql="select * from client";
        $res=mysqli_query($lien,$sql);

        while ($row = mysqli_fetch_assoc($res)) {
           echo '<tr class="text-dark">';
           echo '<td>' . $row['Id'] . '</td>';
           echo '<td>' . $row['Nom'] . '</td>';
           echo '<td>' . $row['Prenom'] . '</td>';
           echo '<td>' . $row['Tel'] . '</td>';
           echo '<td>' . $row['Ville'] . '</td>';
           echo '<td>' . $row['Adresse'] . '</td>';
           echo '<td>' . $row['Email'] . '</td>';
           echo '<td>' . $row['Pwd'] . '</td>';
           ?>
   
   
   <form action="Mod.php" method="post" > <input type="hidden" name="id" value="<?php echo $row['Id'] ?>"> <td><button name="Edit" class="btn btn-success mb-3" >Edit </button></td></form>
        <form action="Sup.php" method="post" > <input type="hidden" name="id" value="<?php echo $row['Id'] ?>"> <td><button name="Delete" class="btn btn-success mb-3 bg-danger" >Delete </button></td></form>
        
           </tr>
           <?php
           
          
        }
        mysqli_close($lien);
    }

    function afficher_from_db_produit()
    {
        $lien=connectMaBasi();
        $sql="select * from Produit";
        $res=mysqli_query($lien,$sql);

        while ($row = mysqli_fetch_assoc($res)) {
            echo '<tr class="text-dark">';
            echo '<td>' . $row['Reference'] . '</td>';
           

            echo '<td>' . $row['Prix'] . '</td>';
            echo '<td>' . $row['Designation'] . '</td>';
            echo '<td>' . $row['Categorie'] . '</td>';
            echo '<td>' . $row['Prixacquisition'] . '</td>';
            echo '<td>' . $row['Prix'] . '</td>';?>
           <form action="Modproduit.php" method="post" > <input type="hidden" name="id" value="<?php echo $row['Reference'] ?>"> <td><button name="Edit" class="btn btn-success mb-3" >Edit </button></td></form>
        <form action="Supproduit.php" method="post" > <input type="hidden" name="id" value="<?php echo $row['Reference'] ?>"> <td><button name="Delete" class="btn btn-success mb-3 bg-danger" >Delete </button></td></form>

         </tr>
            <?php
           
            echo '</tr>';

        }
        mysqli_close($lien);
    }
    
    





///////////////////////////////////////////////////////////////////////////////////////////////////
    function connexion($email,$pwd)
    {
        $lien=connectMaBasi();
        $sql="select * from client where email=$email and pwd=$pwd";
        mysqli_query($lien,$sql)or die('Erreur SQL !'.$sql.'<br>'.mysqli_error($lien));
        if($sql['id'] != false )
        {
            //header
        }else{

            $msg="les infos incorrect !!";
        }
        mysqli_close($lien);
    }
    function creer_compte($nom,$prenom,$tel,$ville,$adr,$email,$pwd)
    {
        $lien=connectMaBasi();
        $sql="insert into client(nom,prenom,tel,ville,adresse,email,pwd) values ('$nom','$prenom','$tel','$ville','$adr','$email','$pwd')";
        mysqli_query($lien,$sql)or die('Erreur SQL !'.$sql.'<br>'.mysqli_error($lien));
        mysqli_close($lien);



        ///////////////////////////////////////////////////////////////////////////////////////////////////


    }
    function ajouter_clnt($nom,$prenom,$tel,$ville,$adresse,$Email,$password)
    {
        $lien=connectMaBasi();
        $sql = "insert into client( Nom, Prenom, Tel, Ville, Adresse, Email, Pwd) VALUES ('$nom', '$prenom', '$tel', '$ville', '$adresse', '$Email', '$password')";
        mysqli_query($lien,$sql)or die('Erreur SQL !'.$sql.'<br>'.mysqli_error($lien));
        mysqli_close($lien);
    }
    function maj_clnt($id, $nom, $prenom, $tel, $ville, $adresse, $email, $password)
{
    $lien = connectMaBasi();
    $sql = "updet client set Nom = '$nom', Prenom = '$prenom', Tel = '$tel', Ville = '$ville', Adresse = '$adresse', Email = '$email', Pwd = '$password' WHERE Id = $id";
    mysqli_query($lien, $sql) or die('Erreur SQL !' . $sql . '<br>' . mysqli_error($lien));
    mysqli_close($lien);
}
function supprimer_clnt($id)
    {
        $lien=connectMaBasi();
        $sql="delete from client where Id = $id ";
        mysqli_query($lien,$sql)or die('Erreur SQL !'.$sql.'<br>'.mysqli_error($lien));
        mysqli_close($lien);
    }
     
    function supprimer_produit($Reference)
    {
        $lien=connectMaBasi();
        $sql="delete from produit where Reference = $Reference ";
        mysqli_query($lien,$sql)or die('Erreur SQL !'.$sql.'<br>'.mysqli_error($lien));
        mysqli_close($lien);
    }
    function maj_produit($Reference, $Prix, $Designation, $Categorie, $Prixacquisition)
    {
        $lien = connectMaBasi();
        $sql = "UPDATE produit SET Prix = '$Prix', Designation = '$Designation', Categorie = '$Categorie', Prixacquisition = '$Prixacquisition' WHERE Reference = '$Reference'";
        mysqli_query($lien, $sql) or die('Erreur SQL !' . $sql . '<br>' . mysqli_error($lien));
        mysqli_close($lien);
    }
    ///////////////////////////////////////////////////////////
    function ajouter_cmd($num, $numclt)
{
    $lien=connectMaBasi();
    $sql = "insert into commande( Num, Numclt) VALUES ('$num', '$numclt')";
    mysqli_query($lien,$sql)or die('Erreur SQL !'.$sql.'<br>'.mysqli_error($lien));
    mysqli_close($lien);
}

function maj_cmd($num, $date, $numclt)
{
    $lien = connectMaBasi();
    $sql = "update commande set Date = '$date', NumClt = '$numclt' where num = $num";
    mysqli_query($lien, $sql) or die('Erreur SQL !' . $sql . '<br>' . mysqli_error($lien));
    mysqli_close($lien);
}

function supprimer_cmd($num)
{
    $lien=connectMaBasi();
    $sql="delete from Commande where Num = '$num'";
    mysqli_query($lien,$sql)or die('Erreur SQL !'.$sql.'<br>'.mysqli_error($lien));
    mysqli_close($lien);
}


function afficher_from_db_commande()
{
    $lien=connectMaBasi();
    $sql="select * from commande";
    $res=mysqli_query($lien,$sql);

    while ($row = mysqli_fetch_assoc($res)) {
        echo '<tr class="text-dark">';
        echo '<td>' . $row['Num'] . '</td>';
        echo '<td>' . $row['Date'] . '</td>';
        echo '<td>' . $row['Numclt'] . '</td>';
                                     ?>
        <form action="Modcommande.php" method="post" > <input type="hidden" name="id" value="<?php echo $row['Num'] ?>"> <td><button name="Edit" class="btn btn-success mb-3" >Edit </button></td></form>
        <form action="Supcommande.php" method="post" > <input type="hidden" name="id" value="<?php echo $row['Num'] ?>"> <td><button name="Delete" class="btn btn-success mb-3 bg-danger" >Delete </button></td></form>

     </tr>
        <?php
       
        echo '</tr>';

    }
    mysqli_close($lien);
}
function ajouter_ligne($refpod, $numcmd, $quantite)
{
    $lien = connectMaBasi();
    $sql = "INSERT INTO lignedecommande(refprodu, numcmd, quantite) VALUES ('$refpod', '$numcmd', '$quantite')";
    mysqli_query($lien, $sql) or die('Erreur SQL !' . $sql . '<br>' . mysqli_error($lien));
    mysqli_close($lien);
}

function maj_ligne( $refprodu, $numcmd, $quantite)
{
    $lien = connectMaBasi();
    $sql = "UPDATE lignedecommande SET  numcmd = '$numcmd', quantite = '$quantite' WHERE refprodu = $refprodu";
    mysqli_query($lien, $sql) or die('Erreur SQL !' . $sql . '<br>' . mysqli_error($lien));
    mysqli_close($lien);
}

function supprimer_ligne($refprodu)
{
    $lien = connectMaBasi();
    $sql = "DELETE FROM lignedecommande WHERE refprodu = '$refprodu'";
    mysqli_query($lien, $sql) or die('Erreur SQL !' . $sql . '<br>' . mysqli_error($lien));
    mysqli_close($lien);
}
function afficher_from_db_ligne()
{
    $lien=connectMaBasi();
    $sql="SELECT * FROM lignedecommande";
    $res=mysqli_query($lien,$sql);

    while ($row = mysqli_fetch_assoc($res)) {
       echo '<tr class="text-dark">';
       echo '<td>' . $row['refprodu'] . '</td>';
       echo '<td>' . $row['numcmd'] . '</td>';
       echo '<td>' . $row['quantite'] . '</td>';
      
       ?>
   
       <form action="Modligne.php" method="post" > <input type="hidden" name="id" value="<?php echo $row['refprodu'] ?>"> <td><button name="Edit" class="btn btn-success mb-3" >Edit </button></td></form>
       <form action="Supligne.php" method="post" > <input type="hidden" name="id" value="<?php echo $row['refprodu'] ?>"> <td><button name="Delete" class="btn btn-success mb-3 bg-danger" >Delete </button></td></form>

       </tr>
    <?php
    }
}

    




    





?>
