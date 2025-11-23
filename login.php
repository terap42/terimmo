<?php

include 'components/connect.php';

if(isset($_COOKIE['user_id'])){
   $user_id = $_COOKIE['user_id'];
}else{
   $user_id = '';
}

if(isset($_POST['submit'])){

   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING); 
   $pass = sha1($_POST['pass']);
   $pass = filter_var($pass, FILTER_SANITIZE_STRING); 

   $select_users = $conn->prepare("SELECT * FROM `users` WHERE email = ? AND password = ? LIMIT 1");
   $select_users->execute([$email, $pass]);
   $row = $select_users->fetch(PDO::FETCH_ASSOC);

   if($select_users->rowCount() > 0){
      setcookie('user_id', $row['id'], time() + 60*60*24*30, '/');
      header('location:home.php');
   }else{
      $warning_msg[] = 'Adresse e-mail ou mot de passe incorrect !';
   }

}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Connexion</title>

   <!-- Lien CDN Font Awesome -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- Lien du fichier CSS personnalisé -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<!-- section connexion commence -->

<section class="form-container">

   <form action="" method="post">
      <h3>Heureux de vous revoir !</h3>
      <input type="email" name="email" required maxlength="50" placeholder="Entrez votre adresse e-mail" class="box">
      <input type="password" name="pass" required maxlength="20" placeholder="Entrez votre mot de passe" class="box">
      <p>Vous n’avez pas encore de compte ? <a href="register.php">Créer un compte</a></p>
      <input type="submit" value="Se connecter" name="submit" class="btn">
   </form>

</section>

<!-- section connexion se termine -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<?php include 'components/footer.php'; ?>

<!-- Lien du fichier JS personnalisé -->
<script src="js/script.js"></script>

<?php include 'components/message.php'; ?>

</body>
</html>
