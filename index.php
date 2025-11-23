<?php
// Vérifier si l'utilisateur est connecté
if(isset($_COOKIE['user_id'])){
   // Si connecté, rediriger vers listings.php
   header('location:home.php');
   exit();
}else{
   // Si non connecté, rediriger vers home.php
   header('location:listings.php');
   exit();
}
?>