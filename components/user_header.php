<!-- header section starts  -->

<header class="header">

   <nav class="navbar nav-1">
      <section class="flex">
         <!-- ✅ Logo image à la place du texte TERIMMO -->
         <a href="home.php" class="logo">
            <img src="images/lg1.jpg" alt="TERIMMO Logo" class="logo-img">
         </a>

         <ul>
            <li><a href="post_property.php">poster un bien<i class="fas fa-paper-plane"></i></a></li>
         </ul>
      </section>
   </nav>

   <nav class="navbar nav-2">
      <section class="flex">
         <div id="menu-btn" class="fas fa-bars"></div>

         <div class="menu">
            <ul>
               <li><a href="#">mes listes<i class="fas fa-angle-down"></i></a>
                  <ul>
                     <li><a href="dashboard.php">Tableau de board</a></li>
                     <li><a href="post_property.php">poster une propriété</a></li>
                     <li><a href="my_listings.php">mes annonces</a></li>
                  </ul>
               </li>
               <li><a href="#">options<i class="fas fa-angle-down"></i></a>
                  <ul>
                     <li><a href="search.php">filtrer la recherche</a></li>
                     <li><a href="listings.php">toutes les annonces</a></li>
                  </ul>
               </li>
               <li><a href="#">help<i class="fas fa-angle-down"></i></a>
                  <ul>
                     <li><a href="about.php">à propos de nous</a></li>
                     <li><a href="contact.php">contact us</a></li>
                     <li><a href="contact.php#faq">FAQ</a></li>
                  </ul>
               </li>
            </ul>
         </div>

         <ul>
            <li><a href="saved.php">enregistré<i class="far fa-heart"></i></a></li>
            <li><a href="#">compte <i class="fas fa-angle-down"></i></a>
               <ul>
                  <li><a href="login.php">Connexion user</a></li>
                  <li><a href="admin/login.php">Connexion admin</a></li>
                  <li><a href="register.php">inscrivez-vous</a></li>
                  <?php if($user_id != ''){ ?>
                  <li><a href="update.php">mettre à jour le profil</a></li>
                  <li><a href="components/user_logout.php" onclick="return confirm('logout from this website?');">logout</a></li>
                  <?php } ?>
               </ul>
            </li>
         </ul>
      </section>
   </nav>

</header>

<!-- header section ends -->

<!-- ✅ CSS intégré -->
<style>
   .header {
      width: 100%;
      background: #fff;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      z-index: 1000;
   }

   .navbar {
      width: 100%;
      padding: 10px 20px;
   }

   .flex {
      display: flex;
      align-items: center;
      justify-content: space-between;
   }

   .logo img.logo-img {
      height: 100px; /* ✅ ajuste la taille de ton logo */
      width: 250px;
      object-fit: contain;
   }

   .navbar.nav-1 {
      background-color: #1c1c1c;
      color: #fff;
   }

   .navbar.nav-1 a {
      color: #fff;
   }

   .navbar.nav-1 ul li a {
      background: #fff;
      color: #000;
      padding: 6px 15px;
      border-radius: 5px;
      font-weight: 600;
      transition: background 0.3s;
   }

   .navbar.nav-1 ul li a:hover {
      background: #c82333;
      color: #fff;
   }

   .navbar.nav-2 {
      background: #fff;
   }

   .navbar.nav-2 ul {
      list-style: none;
      margin: 0;
      padding: 0;
   }

   .navbar.nav-2 ul li {
      position: relative;
      display: inline-block;
      margin-left: 20px;
   }

   .navbar.nav-2 ul li a {
      color: #333;
      font-weight: 500;
      text-decoration: none;
      transition: color 0.3s;
   }

   .navbar.nav-2 ul li a:hover {
      color: #c82333;
   }

   .navbar.nav-2 ul li ul {
      position: absolute;
      top: 100%;
      left: 0;
      background: #fff;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      display: none;
      padding: 10px 0;
      border-radius: 5px;
   }

   .navbar.nav-2 ul li:hover ul {
      display: block;
   }

   .navbar.nav-2 ul li ul li {
      display: block;
      margin: 0;
      padding: 5px 20px;
   }

   .navbar.nav-2 ul li ul li a {
      color: #333;
      font-size: 14px;
   }

   #menu-btn {
      display: none;
      cursor: pointer;
      font-size: 20px;
   }

   @media (max-width: 768px) {
      #menu-btn {
         display: block;
      }
      .menu {
         display: none;
      }
   }
</style>
