<?php  

include 'components/connect.php';

if(isset($_COOKIE['user_id'])){
   $user_id = $_COOKIE['user_id'];
}else{
   $user_id = '';
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>À propos de nous | TERIMMO</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<!-- about section starts  -->

<section class="about">

   <div class="row">
      <div class="image">
         <img src="images/accueil1.png" alt="">
      </div>
      <div class="content">
         <h3>Pourquoi choisir TERIMMO ?</h3>
         <p>TERIMMO est une plateforme immobilière tchadienne qui simplifie la recherche, la vente et la location de biens immobiliers. 
         Que vous soyez à N’Djamena, Moundou ou Abéché, nous vous aidons à trouver la maison, le terrain ou l’appartement idéal, 
         en toute sécurité et transparence. Notre mission est de rapprocher les propriétaires et les locataires grâce à une expérience moderne, rapide et fiable.</p>
         <a href="contact.php" class="inline-btn">Nous contacter</a>
      </div>
   </div>

</section>

<!-- about section ends -->

<!-- steps section starts  -->

<section class="steps">

   <h1 class="heading">3 étapes simples</h1>

   <div class="box-container">

      <div class="box">
         <img src="images/step-1.png" alt="">
         <h3>Recherchez un bien</h3>
         <p>Parcourez des centaines d’annonces vérifiées à travers le Tchad selon vos besoins : type de bien, localisation, prix et plus encore.</p>
      </div>

      <div class="box">
         <img src="images/step-2.png" alt="">
         <h3>Contactez un agent</h3>
         <p>Nos agents et propriétaires sont disponibles pour répondre à vos questions et vous accompagner dans chaque étape de votre projet immobilier.</p>
      </div>

      <div class="box">
         <img src="images/step-3.png" alt="">
         <h3>Profitez de votre nouveau bien</h3>
         <p>Emménagez sereinement dans votre nouveau logement ou développez vos projets sur votre terrain, en toute confiance avec TERIMMO.</p>
      </div>

   </div>

</section>

<!-- steps section ends -->

<!-- review section starts  -->

<section class="reviews">

   <h1 class="heading">Avis de nos clients</h1>

   <div class="box-container">

      <div class="box">
         <div class="user">
            <img src="images/a.png" alt="">
            <div>
               <h3>Ali Terap</h3>
               <div class="stars">
                  <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
               </div>
            </div>
         </div>
         <p>Grâce à TERIMMO, j’ai trouvé une belle maison à N’Djamena en quelques jours seulement. Le service est rapide et professionnel !</p>
      </div>

      <div class="box">
         <div class="user">
            <img src="images/a.png" alt="">
            <div>
               <h3>Mahamat Idriss</h3>
               <div class="stars">
                  <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
               </div>
            </div>
         </div>
         <p>Une plateforme simple à utiliser, des agents disponibles et surtout des annonces fiables. Je recommande à 100 % !</p>
      </div>

      <div class="box">
         <div class="user">
            <img src="images/b.png" alt="">
            <div>
               <h3>Hawa Ngarmadjal</h3>
               <div class="stars">
                  <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
               </div>
            </div>
         </div>
         <p>J’ai mis mon terrain en vente sur TERIMMO, et j’ai trouvé un acheteur très rapidement. Une belle initiative tchadienne !</p>
      </div>

      <div class="box">
         <div class="user">
            <img src="images/c.png" alt="">
            <div>
               <h3>Saleh Moussa</h3>
               <div class="stars">
                  <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
               </div>
            </div>
         </div>
         <p>Interface fluide, design agréable, et surtout une équipe à l’écoute. Je passe toujours par TERIMMO pour mes recherches.</p>
      </div>

   </div>

</section>

<!-- review section ends -->

<?php include 'components/footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>

</body>
</html>
