<?php 
    function connectMaBasi()
    {
        $basi=mysqli_connect('localhost','root','','database');
        return $basi;
    }
    
    
    //La fonction mysqli_connect retourne une ressource de connexion MySQL si la connexion est réussie, ou FALSE si la connexion échoue.
?>