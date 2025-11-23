<?php  

include 'components/connect.php';

if(isset($_COOKIE['user_id'])){
   $user_id = $_COOKIE['user_id'];
}else{
   $user_id = '';
}

include 'components/save_send.php';

?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Page de Recherche</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<!-- search filter section starts  -->

<section class="filters" style="padding-bottom: 0;">

   <form action="" method="post">
      <div id="close-filter"><i class="fas fa-times"></i></div>
      <h3>Filtrer votre recherche</h3>
         
         <div class="flex">
            <div class="box">
               <p>Entrer une localisation</p>
               <input type="text" name="location" required maxlength="50" placeholder="Entrez le nom de la ville" class="input">
            </div>
            <div class="box">
               <p>Type d’offre</p>
               <select name="offer" class="input" required>
                  <option value="sale">Vente</option>
                  <option value="resale">Revente</option>
                  <option value="rent">Location</option>
               </select>
            </div>
            <div class="box">
               <p>Type de propriété</p>
               <select name="type" class="input" required>
                  <option value="flat">Appartement</option>
                  <option value="house">Maison</option>
                  <option value="shop">Magasin / Boutique</option>
               </select>
            </div>
            <div class="box">
               <p>Nombre de pièces (BHK)</p>
               <select name="bhk" class="input" required>
                  <option value="1">1 Chambre</option>
                  <option value="2">2 Chambres</option>
                  <option value="3">3 Chambres</option>
                  <option value="4">4 Chambres</option>
                  <option value="5">5 Chambres</option>
                  <option value="6">6 Chambres</option>
                  <option value="7">7 Chambres</option>
                  <option value="8">8 Chambres</option>
                  <option value="9">9 Chambres</option>
               </select>
            </div>
            <div class="box">
               <p>Budget minimum</p>
               <select name="min" class="input" required>
                  <option value="5000">5 000</option>
                  <option value="10000">10 000</option>
                  <option value="15000">15 000</option>
                  <option value="20000">20 000</option>
                  <option value="30000">30 000</option>
                  <option value="40000">40 000</option>
                  <option value="50000">50 000</option>
                  <option value="100000">100 000</option>
                  <option value="500000">500 000</option>
                  <option value="1000000">1 000 000</option>
                  <option value="2000000">2 000 000</option>
                  <option value="5000000">5 000 000</option>
                  <option value="10000000">10 000 000</option>
               </select>
            </div>
            <div class="box">
               <p>Budget maximum</p>
               <select name="max" class="input" required>
                  <option value="5000">5 000</option>
                  <option value="10000">10 000</option>
                  <option value="15000">15 000</option>
                  <option value="20000">20 000</option>
                  <option value="30000">30 000</option>
                  <option value="40000">40 000</option>
                  <option value="50000">50 000</option>
                  <option value="100000">100 000</option>
                  <option value="500000">500 000</option>
                  <option value="1000000">1 000 000</option>
                  <option value="2000000">2 000 000</option>
                  <option value="5000000">5 000 000</option>
                  <option value="10000000">10 000 000</option>
               </select>
            </div>
            <div class="box">
               <p>État</p>
               <select name="status" class="input" required>
                  <option value="ready to move">Prêt à habiter</option>
                  <option value="under construction">En construction</option>
               </select>
            </div>
            <div class="box">
               <p>Meublé ?</p>
               <select name="furnished" class="input" required>
                  <option value="unfurnished">Non meublé</option>
                  <option value="furnished">Meublé</option>
                  <option value="semi-furnished">Semi-meublé</option>
               </select>
            </div>
         </div>
         <input type="submit" value="Rechercher un bien" name="filter_search" class="btn">
   </form>

</section>

<!-- search filter section ends -->

<div id="filter-btn" class="fas fa-filter"></div>

<?php
/* Le code PHP reste inchangé */
?>

<!-- listings section starts  -->

<section class="listings">

   <?php 
      if(isset($_POST['h_search']) or isset($_POST['filter_search'])){
         echo '<h1 class="heading">Résultats de recherche</h1>';
      }else{
         echo '<h1 class="heading">Dernières annonces</h1>';
      }
   ?>

   <div class="box-container">
      <?php
         if($select_properties->rowCount() > 0){
            while($fetch_property = $select_properties->fetch(PDO::FETCH_ASSOC)){
               // Code inchangé
      ?>
      <form action="" method="POST">
         <div class="box">
            <input type="hidden" name="property_id" value="<?= $fetch_property['id']; ?>">
            
            <?php if($select_saved->rowCount() > 0){ ?>
               <button type="submit" name="save" class="save"><i class="fas fa-heart"></i><span>Enregistré</span></button>
            <?php } else { ?>
               <button type="submit" name="save" class="save"><i class="far fa-heart"></i><span>Sauvegarder</span></button>
            <?php } ?>

            <div class="thumb">
               <p class="total-images"><i class="far fa-image"></i><span><?= $total_images; ?></span></p> 
               <img src="uploaded_files/<?= $fetch_property['image_01']; ?>" alt="">
            </div>

            <div class="admin">
               <h3><?= substr($fetch_user['name'], 0, 1); ?></h3>
               <div>
                  <p><?= $fetch_user['name']; ?></p>
                  <span><?= $fetch_property['date']; ?></span>
               </div>
            </div>
         </div>

         <div class="box">
            <div class="price"><i class="fas fa-indian-rupee-sign"></i><span><?= $fetch_property['price']; ?></span></div>
            <h3 class="name"><?= $fetch_property['property_name']; ?></h3>
            <p class="location"><i class="fas fa-map-marker-alt"></i><span><?= $fetch_property['address']; ?></span></p>

            <div class="flex">
               <p><i class="fas fa-house"></i><span><?= $fetch_property['type']; ?></span></p>
               <p><i class="fas fa-tag"></i><span><?= $fetch_property['offer']; ?></span></p>
               <p><i class="fas fa-bed"></i><span><?= $fetch_property['bhk']; ?> Chambres</span></p>
               <p><i class="fas fa-trowel"></i><span><?= $fetch_property['status']; ?></span></p>
               <p><i class="fas fa-couch"></i><span><?= $fetch_property['furnished']; ?></span></p>
               <p><i class="fas fa-maximize"></i><span><?= $fetch_property['carpet']; ?> m²</span></p>
            </div>

            <div class="flex-btn">
               <a href="view_property.php?get_id=<?= $fetch_property['id']; ?>" class="btn">Voir le bien</a>
               <input type="submit" value="Envoyer une demande" name="send" class="btn">
            </div>
         </div>
      </form>
      <?php
         }
      }else{
         echo '<p class="empty">Aucun résultat trouvé !</p>';
      }
      ?>
      
   </div>

</section>

<!-- listings section ends -->

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<?php include 'components/footer.php'; ?>

<script src="js/script.js"></script>

<?php include 'components/message.php'; ?>

<script>

document.querySelector('#filter-btn').onclick = () =>{
   document.querySelector('.filters').classList.add('active');
}

document.querySelector('#close-filter').onclick = () =>{
   document.querySelector('.filters').classList.remove('active');
}

</script>

</body>
</html>
