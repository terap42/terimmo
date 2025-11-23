<?php  

include 'components/connect.php';

if(isset($_COOKIE['user_id'])){
   $user_id = $_COOKIE['user_id'];
}else{
   $user_id = '';
}

if(isset($_POST['send'])){

   $msg_id = create_unique_id();
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $number = $_POST['number'];
   $number = filter_var($number, FILTER_SANITIZE_STRING);
   $message = $_POST['message'];
   $message = filter_var($message, FILTER_SANITIZE_STRING);

   $verify_contact = $conn->prepare("SELECT * FROM `messages` WHERE name = ? AND email = ? AND number = ? AND message = ?");
   $verify_contact->execute([$name, $email, $number, $message]);

   if($verify_contact->rowCount() > 0){
      $warning_msg[] = 'Message déjà envoyé !';
   }else{
      $send_message = $conn->prepare("INSERT INTO `messages`(id, name, email, number, message) VALUES(?,?,?,?,?)");
      $send_message->execute([$msg_id, $name, $email, $number, $message]);
      $success_msg[] = 'Message envoyé avec succès !';
   }

}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Contactez-nous</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<!-- section contact démarre -->

<section class="contact">

   <div class="row">
      <div class="image">
         <img src="images/contact-img.svg" alt="">
      </div>
      <form action="" method="post">
         <h3>Contactez-nous</h3>
         <input type="text" name="name" required maxlength="50" placeholder="Entrez votre nom complet" class="box">
         <input type="email" name="email" required maxlength="50" placeholder="Entrez votre adresse e-mail" class="box">
         <input type="number" name="number" required maxlength="10" max="9999999999" min="0" placeholder="Entrez votre numéro de téléphone" class="box">
         <textarea name="message" placeholder="Écrivez votre message ici..." required maxlength="1000" cols="30" rows="10" class="box"></textarea>
         <input type="submit" value="Envoyer le message" name="send" class="btn">
      </form>
   </div>

</section>

<!-- section contact se termine -->

<!-- section FAQ démarre -->

<section class="faq" id="faq">

   <h1 class="heading">Questions Fréquemment Posées (FAQ)</h1>

   <div class="box-container">

      <div class="box active">
         <h3><span>Comment annuler une réservation ?</span><i class="fas fa-angle-down"></i></h3>
         <p>Pour annuler une réservation, veuillez accéder à votre espace personnel, choisir la réservation concernée et cliquer sur "Annuler". Vous recevrez une confirmation par e-mail.</p>
      </div>

      <div class="box active">
         <h3><span>Quand vais-je obtenir la possession de mon bien ?</span><i class="fas fa-angle-down"></i></h3>
         <p>La date de possession dépend du contrat de vente. En général, elle est précisée dans votre accord d’achat ou après le paiement complet du bien.</p>
      </div>

      <div class="box">
         <h3><span>Où puis-je payer le loyer ?</span><i class="fas fa-angle-down"></i></h3>
         <p>Le paiement du loyer peut se faire directement en ligne via votre compte, par virement bancaire ou en espèces auprès de notre agence partenaire.</p>
      </div>

      <div class="box">
         <h3><span>Comment contacter les acheteurs ou les propriétaires ?</span><i class="fas fa-angle-down"></i></h3>
         <p>Vous pouvez contacter les acheteurs ou propriétaires via la messagerie intégrée à votre espace utilisateur ou en utilisant les coordonnées fournies dans l’annonce.</p>
      </div>

      <div class="box">
         <h3><span>Pourquoi mon annonce n’apparaît-elle pas ?</span><i class="fas fa-angle-down"></i></h3>
         <p>Vérifiez que votre annonce a bien été validée et qu’elle respecte les conditions de publication. Cela peut également prendre quelques heures avant d’être visible en ligne.</p>
      </div>

      <div class="box">
         <h3><span>Comment promouvoir mon annonce ?</span><i class="fas fa-angle-down"></i></h3>
         <p>Pour donner plus de visibilité à votre annonce, vous pouvez opter pour nos options premium ou la mettre en avant sur la page d’accueil.</p>
      </div>

   </div>

</section>

<!-- section FAQ se termine -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<?php include 'components/footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>

<?php include 'components/message.php'; ?>

</body>
</html>
