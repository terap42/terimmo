<?php  
// Désactiver l'affichage des erreurs en production
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

include 'components/connect.php';

if(isset($_COOKIE['user_id'])){
   $user_id = $_COOKIE['user_id'];
}else{
   $user_id = '';
   header('location:login.php');
}

// Fonction pour nettoyer les données
function clean_input($data) {
   $data = trim($data);
   $data = stripslashes($data);
   $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
   return $data;
}

if(isset($_POST['post'])){

   $id = create_unique_id();
   $property_name = clean_input($_POST['property_name']);
   $price = clean_input($_POST['price']);
   $deposite = clean_input($_POST['deposite']);
   $address = clean_input($_POST['address']);
   $offer = clean_input($_POST['offer']);
   $type = clean_input($_POST['type']);
   $status = clean_input($_POST['status']);
   $furnished = clean_input($_POST['furnished']);
   $bhk = clean_input($_POST['bhk']);
   $bedroom = clean_input($_POST['bedroom']);
   $bathroom = clean_input($_POST['bathroom']);
   $balcony = clean_input($_POST['balcony']);
   $carpet = clean_input($_POST['carpet']);
   $age = clean_input($_POST['age']);
   $total_floors = clean_input($_POST['total_floors']);
   $room_floor = clean_input($_POST['room_floor']);
   $loan = clean_input($_POST['loan']);
   $description = clean_input($_POST['description']);

   // Gestion des équipements
   $lift = isset($_POST['lift']) ? clean_input($_POST['lift']) : 'no';
   $security_guard = isset($_POST['security_guard']) ? clean_input($_POST['security_guard']) : 'no';
   $play_ground = isset($_POST['play_ground']) ? clean_input($_POST['play_ground']) : 'no';
   $garden = isset($_POST['garden']) ? clean_input($_POST['garden']) : 'no';
   $water_supply = isset($_POST['water_supply']) ? clean_input($_POST['water_supply']) : 'no';
   $power_backup = isset($_POST['power_backup']) ? clean_input($_POST['power_backup']) : 'no';
   $parking_area = isset($_POST['parking_area']) ? clean_input($_POST['parking_area']) : 'no';
   $gym = isset($_POST['gym']) ? clean_input($_POST['gym']) : 'no';
   $shopping_mall = isset($_POST['shopping_mall']) ? clean_input($_POST['shopping_mall']) : 'no';
   $hospital = isset($_POST['hospital']) ? clean_input($_POST['hospital']) : 'no';
   $school = isset($_POST['school']) ? clean_input($_POST['school']) : 'no';
   $market_area = isset($_POST['market_area']) ? clean_input($_POST['market_area']) : 'no';

   // Dossier d’upload
   $upload_dir = __DIR__ . '/uploaded_files';
   if(!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
   if(!is_writable($upload_dir)) chmod($upload_dir, 0777);

   // Gestion des images
   $rename_image_01 = $rename_image_02 = $rename_image_03 = $rename_image_04 = $rename_image_05 = '';

   // Image principale (obligatoire)
   if(isset($_FILES['image_01']) && $_FILES['image_01']['error'] === UPLOAD_ERR_OK){
      $image_01 = $_FILES['image_01']['name'];
      $image_01_tmp_name = $_FILES['image_01']['tmp_name'];
      $image_01_ext = strtolower(pathinfo($image_01, PATHINFO_EXTENSION));
      $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

      if(in_array($image_01_ext, $allowed_extensions)){
         $rename_image_01 = create_unique_id().'.'.$image_01_ext;
         move_uploaded_file($image_01_tmp_name, "$upload_dir/$rename_image_01");
      } else {
         $warning_msg[] = 'Format de l’image principale non autorisé.';
      }
   } else {
      $warning_msg[] = 'L’image principale est obligatoire.';
   }

   // Images supplémentaires
   for($i = 2; $i <= 5; $i++){
      if(isset($_FILES["image_0$i"]) && $_FILES["image_0$i"]['error'] === UPLOAD_ERR_OK){
         $ext = strtolower(pathinfo($_FILES["image_0$i"]['name'], PATHINFO_EXTENSION));
         if(in_array($ext, ['jpg','jpeg','png','gif','webp'])){
            ${"rename_image_0$i"} = create_unique_id().".$ext";
            move_uploaded_file($_FILES["image_0$i"]['tmp_name'], "$upload_dir/".${"rename_image_0$i"});
         }
      }
   }

   // Insertion en base de données
   if(!empty($rename_image_01)){
      try {
         $insert_property = $conn->prepare("INSERT INTO `property`(id, user_id, property_name, address, price, type, offer, status, furnished, bhk, deposite, bedroom, bathroom, balcony, carpet, age, total_floors, room_floor, loan, lift, security_guard, play_ground, garden, water_supply, power_backup, parking_area, gym, shopping_mall, hospital, school, market_area, image_01, image_02, image_03, image_04, image_05, description) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"); 
         $insert_property->execute([$id, $user_id, $property_name, $address, $price, $type, $offer, $status, $furnished, $bhk, $deposite, $bedroom, $bathroom, $balcony, $carpet, $age, $total_floors, $room_floor, $loan, $lift, $security_guard, $play_ground, $garden, $water_supply, $power_backup, $parking_area, $gym, $shopping_mall, $hospital, $school, $market_area, $rename_image_01, $rename_image_02, $rename_image_03, $rename_image_04, $rename_image_05, $description]);
         $success_msg[] = 'Annonce immobilière publiée avec succès !';
      } catch(Exception $e) {
         $warning_msg[] = 'Erreur lors de l’enregistrement dans la base de données.';
         error_log("Erreur SQL : " . $e->getMessage());
      }
   }

}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Publier une annonce</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>

<section class="property-form">

   <form action="" method="POST" enctype="multipart/form-data">
      <h3>Publiez votre bien immobilier</h3>
      <div class="box">
         <p>Nom du bien <span>*</span></p>
         <input type="text" name="property_name" required maxlength="50" placeholder="Ex : Appartement moderne à N'Djamena" class="input">
      </div>

      <div class="flex">
         <div class="box">
            <p>Prix du bien (FCFA) <span>*</span></p>
            <input type="number" name="price" required min="0" placeholder="Saisissez le prix" class="input">
         </div>
         <div class="box">
            <p>Montant de la caution <span>*</span></p>
            <input type="number" name="deposite" required min="0" placeholder="Saisissez le dépôt de garantie" class="input">
         </div>
         <div class="box">
            <p>Adresse complète <span>*</span></p>
            <input type="text" name="address" required maxlength="100" placeholder="Ex : Quartier Chagoua, N'Djamena" class="input">
         </div>
      </div>

      <div class="flex">
         <div class="box">
            <p>Type d’offre <span>*</span></p>
            <select name="offer" required class="input">
               <option value="sale">Vente</option>
               <option value="resale">Revente</option>
               <option value="rent">Location</option>
            </select>
         </div>
         <div class="box">
            <p>Type de bien <span>*</span></p>
            <select name="type" required class="input">
               <option value="flat">Appartement</option>
               <option value="house">Maison</option>
               <option value="shop">Commerce</option>
            </select>
         </div>
         <div class="box">
            <p>État du bien <span>*</span></p>
            <select name="status" required class="input">
               <option value="ready to move">Prêt à habiter</option>
               <option value="under construction">En construction</option>
            </select>
         </div>
      </div>

      <div class="box">
         <p>Description du bien <span>*</span></p>
         <textarea name="description" maxlength="1000" class="input" required cols="30" rows="10" placeholder="Décrivez le bien, ses avantages, sa proximité, etc."></textarea>
      </div>

      <div class="box">
         <p>Image principale <span>*</span></p>
         <input type="file" name="image_01" class="input" accept="image/*" required>
      </div>
      <div class="flex"> 
         <div class="box"><p>Image 02</p><input type="file" name="image_02" class="input" accept="image/*"></div>
         <div class="box"><p>Image 03</p><input type="file" name="image_03" class="input" accept="image/*"></div>
         <div class="box"><p>Image 04</p><input type="file" name="image_04" class="input" accept="image/*"></div>
         <div class="box"><p>Image 05</p><input type="file" name="image_05" class="input" accept="image/*"></div>
      </div>

      <input type="submit" value="Publier l’annonce" class="btn" name="post">
   </form>

</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<?php include 'components/footer.php'; ?>
<script src="js/script.js"></script>
<?php include 'components/message.php'; ?>

</body>
</html>
