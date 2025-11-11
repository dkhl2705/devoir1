<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="accueil.css">
    <title>Document</title>
</head>
<body>
    <!-- ICI COMMENCE LE HEADER -->
    <header>
        <div class="first-div">
            <div class="second-div1">
              <nav>
                 <ul>
                    <li><button style="border: none; background-color: white;"><img src="Image/logo3 site.png" alt="logo" width="30px" height="30px"></button></li>
                   <li ><a href="#">accueil</a></li>
                   <li><a href="HOMME.php">Hommes</a></li>
                   <li><a href="FEMME.php">Femmes</a></li>
                   <li><a href="#">Themes</a></li>
                   <li><a href="page.php">pages</a></li>
                   <li><a href="collection.php">Collections</a></li>
                 </ul>
                 <h1> FAB <span style="color: blue;"> Shopping</span></h1>
            </div>
            <div class="second-div2">
                <form action="">
                    <input type="text"  placeholder="🔍  Rechercher" >
                </form>
                <a href="panier.php" class="cart-icon" id="cartIcon"><img src="Image/logo2 site.png" alt="logo" width="20px" height="20px" class ="img"><span class="cart-count"></span></a>
            </div>
        </div>
    </header>
    <!--ICI COMMENCE LA PREMIERE SECTION-->
    <section class="section1 reveal">
        <div class="div1-section1">
            <div class="div2-section1">

            </div>
            <div class="div3-section1">
                <!----
                <div class="language-picker">
                    <div class="select-container" id="countryContainer">
                    <button class="select-btn" type="button">
                       <div class="flag" id="currentFlag"></div>
                       <span id="currentCountry">France</span>
                    </button>
                    <div class="dropdown" id="countryDropdown"></div>
                </div>

                <div class="select-container" id="languageContainer">
                <button class="select-btn" type="button">
                <span id="currentLanguage">Français</span>
                </button>
                <div class="dropdown" id="languageDropdown"></div>
                </div>
            </div>
            </div>
        -->
            <div class="div4-section1">
                <img src="Image/logo4 site - Copie.png" alt="logo" width="20px" height="20px">
                <img src="Image/logo5 site.png" alt="logo" width="20px" height="20px">
                <p id="para1" class="fade-text">Bienvenue dans votre Boutique</p>
                <p id="para2" class="fade-text" style="display: none;">welcome to your store</p>
            </div>
            <script src="accueil.js"></script>
        </div>
    </section>
    <!-- Ici commence la deuxieme section -->
    <section class="section2 reveal">
        <div class="div1-section2">
            <div class="images">
                <img src="Image/image47 site.webp" alt="image" width="100%" height="500em">
            <img src="Image/image47 site.webp" alt="image" width="100%" height="500em" style="display: none;">
            <img src="Image/image47 site.webp" alt="image" width="100%" height="500em" style="display: none;">
            </div>
            <div class="supperpose">
                <h1> News Blanks Just Dropped</h1>
                <div class="btns">
                    <a href="HOMME.php" class="btns1">Hommes</a>
                    <a href="FEMME.php" class="btns2">Femmes</a>
                </div>
            </div>
        </div>
     </section>
     <!-- ICI COMMENCE LA SECTION3 -->
    <section class="section3 reveal">
        <div class="div1-section3">
            <p class="slogan">Élégance pensée pour la vie réelle.</p>
            <p class="mini-slogan">Chez FAB Shopping, nous croyons qu’un bon style <br> doit être accessible à tous. Notre sélection combine tendances <br>actuelles et pièces intemporelles, avec une attention particulière portée aux matières <br>et à la durabilité. Explorez nos catégories, inspirez‑vous et faites-vous plaisir.</p>
        </div>
     </section>
     <!-- ICI COMMENCE LA SECTION4 -->
    <section class="section4 reveal">
        <p class="para1">Nouveautés hommes : trouvez votre signature.</p>
        <div class="first_div_section4">
            <div class="first_div_section41 product-card" data-name="Oversize Tee-black" 
     data-price="4000" 
     data-old-price="5000" 
     data-image="Image/image20 site.webp">
                <div class="image-wrap">
                    <img src="Image/image20 site.webp" alt="image" class="alt" width="250px" height="250px">
                    <img src="Image/image42 site.webp" alt="images" width="250px" height="250px">
                    <a href="#" class="buy-link">Acheter</a>
                </div>
                <p class="para2">Oversize Tee-black</p>
                <p class="para3">Prix :
                    <del class="old-price">5 000 FCFA</del>
                    <span class="current-price">4 000 FCFA</span>
                    <span class="discount-badge" aria-hidden="true"></span>
                </p>
            </div>
            <div class="first_div_section42 product-card"data-name="PURE COTTON HEAVYWEIGHT T-SHIRT" 
     data-price="4000" 
     data-old-price="5000" 
     data-image="Image/image1 site.webp">
                <div class="image-wrap">
                    <img src="Image/image1 site.webp" alt="image" class="alt" width="250px" height="250px">
                    <img src="Image/image54 site.webp" alt="images" width="250px" height="250px">
                    <a href="#" class="buy-link">Acheter</a>
                </div>
                <p class="para2">PURE COTTON HEAVYWEIGHT T-SHIRT</p>
                <p class="para3">Prix :
                    <del class="old-price">5 000 FCFA</del>
                    <span class="current-price">4 000 FCFA</span>
                    <span class="discount-badge" aria-hidden="true"></span>
                </p>
            </div>
            <div class="first_div_section43 product-card" data-name="OVERSIZED TEE-PEARL PINK" 
     data-price="4000" 
     data-old-price="5000" 
     data-image="Image/image4 site.webp">
                <div class="image-wrap">
                    <img src="Image/image4 site.webp" alt="image" class="alt" width="250px" height="250px">
                    <img src="Image/image56 site.webp" alt="images" width="250px" height="250px">
                    <a href="#" class="buy-link">Acheter</a>
                </div>
                <p class="para2">OVERSIZED TEE - PEARL PINK</p>
                <p class="para3">Prix :
                    <del class="old-price">5 000 FCFA</del>
                    <span class="current-price">4 000 FCFA</span>
                    <span class="discount-badge" aria-hidden="true"></span>
                </p>
            </div>
            <div class="first_div_section44 product-card" data-name="LOOSE FIT CREW-NECK COTTON T-SHIRT" 
     data-price="4000" 
     data-old-price="5000" 
     data-image="Image/image24 site.webp">                   
                <div class="image-wrap">
                    <img src="Image/image24 site.webp" alt="image" class="alt" width="250px" height="250px">
                    <img src="Image/image52 site.webp" alt="images" width="250px" height="250px">
                    <a href="#" class="buy-link">Acheter</a>
                </div>
                <p class="para2">LOOSE FIT CREW-NECK COTTON T-SHIRT</p>
                <p class="para3">Prix :
                    <del class="old-price">5 000 FCFA</del>
                    <span class="current-price">4 000 FCFA</span>
                    <span class="discount-badge" aria-hidden="true"></span>
                </p>
            </div>
        </div>
        <a href="HOMME.php" class="liens1"> VOIR TOUT</a>
     </section>
    <script src="prix-style.js"></script>
    <!-- ICI COMMENCE LA SECTION5 -->
    <section class="section5 reveal">
        <p class="collection-paragraph">Parcourez nos nouvelles collections — nouveautés et best‑sellers à découvrir maintenant.<br>Profitez de styles pensés pour durer et d’offres exclusives chaque semaine.</p>
    </section>
    <!-- ICI COMMENCE LA SECTION6 -->
    <section class="section6 reveal">
        <p>Autres Collections</p>
        <div class="div1_section6"> 
            <img src="Image/image5 site.webp" alt="image" width="300px" height="400px">
            <img src="Image/image6 site.webp" alt="image" width="300px" height="400px">
            <img src="Image/image7 site.webp" alt="image" width="300px" height="400px">
        </div>
    </section>
    <!-- ICI COMMENCE LA SECTION7 -->
    <section class="section7 reveal">
        <p class="para1">Nouvelle collection femmes — osez la différence, portez l'exceptionnel.</p>
        <div class="first_div_section4">
            <div class="first_div_section41 product-card" data-name="TRENDY CASUAL PULLOVER HOODIE FOR WOMAN" 
     data-price="4000" 
     data-old-price="5000" 
     data-image="Image/image8 site.webp">
                <div class="image-wrap">
                    <img src="Image/image8 site.webp" alt="image" class="alt" width="250px" height="250px">
                    <img src="Image/image9 site.webp" alt="images" width="250px" height="250px">
                    <a href="#" class="buy-link">Acheter</a>
                </div>
                <p class="para2">TRENDY CASUAL PULLOVER HOODIE FOR WOMAN</p>
                <p class="para3">Prix :
                    <del class="old-price">5 000 FCFA</del>
                    <span class="current-price">4 000 FCFA</span>
                    <span class="discount-badge" aria-hidden="true"></span>
                </p>
            </div>
            <div class="first_div_section42 product-card" data-name="OVERSIZE LINEN SHIRT" 
     data-price="4000" 
     data-old-price="5000" 
     data-image="Image/image9 site.webp">
                <div class="image-wrap">
                    <img src="Image/image9 site.webp" alt="image" class="alt" width="250px" height="250px">
                    <img src="Image/image8 site.webp" alt="images" width="250px" height="250px">
                    <a href="#" class="buy-link">Acheter</a>
                </div>
                <p class="para2">OVERSIZE LINEN SHIRT</p>
                <p class="para3">Prix :
                    <del class="old-price">5 000 FCFA</del>
                    <span class="current-price">4 000 FCFA</span>
                    <span class="discount-badge" aria-hidden="true"></span>
                </p>
            </div>
            <div class="first_div_section43 product-card" data-name="Oversize Tee-black" 
     data-price="4000" 
     data-old-price="5000" 
     data-image="Image/image36 site.webp">
                <div class="image-wrap">
                    <img src="Image/image36 site.webp" alt="image" class="alt" width="250px" height="250px">
                    <img src="Image/image10 site.webp" alt="images" width="250px" height="250px">
                    <a href="#" class="buy-link">Acheter</a>
                </div>
                <p class="para2">Oversize Tee-black</p>
                <p class="para3">Prix :
                    <del class="old-price">5 000 FCFA</del>
                    <span class="current-price">4 000 FCFA</span>
                    <span class="discount-badge" aria-hidden="true"></span>
                </p>
            </div>
            <div class="first_div_section44 product-card" data-name="GIRLS SOLID ROUND NECK YELLOW SWEATER" 
     data-price="4000" 
     data-old-price="5000" 
     data-image="Image/image11 site.webp">                   
        <div class="image-wrap">
                    <img src="Image/image11 site.webp" alt="image" class="alt" width="250px" height="250px">
                    <img src="Image/image55 site - Copie.webp" alt="images" width="250px" height="250px">
                    <a href="#" class="buy-link">Acheter</a>
                </div>
                <p class="para2">GIRLS SOLID ROUND NECK YELLOW SWEATER</p>
                <p class="para3">Prix :
                    <del class="old-price">5 000 FCFA</del>
                    <span class="current-price">4 000 FCFA</span>
                    <span class="discount-badge" aria-hidden="true"></span>
                </p>
            </div>
        </div>
        <a href="FEMME.php" class="liens1"> VOIR TOUT</a>
    </section>
    <script src="prix-style.js"></script>
    <section class="section8 reveal">
        <div class="sale-row sale-row--top" aria-hidden="true">
            <div class="sale-track">
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
            </div>
        </div>

        <div class="section8-center">
            <div class="center-item">NEW ARRIVAL</div>
            <div class="center-sep" aria-hidden="true"></div>
            <div class="center-item">BEST SELLER</div>
            <div class="center-sep" aria-hidden="true"></div>
            <div class="center-item">GET UP TO 15% OFF</div>
            <div class="center-sep" aria-hidden="true"></div>
            <div class="center-item">NEW STYLE</div>
            <div class="center-sep" aria-hidden="true"></div>
            <div class="center-item">HOT BRANDS</div>
        </div>

        <div class="sale-row sale-row--bottom" aria-hidden="true">
            <div class="sale-track">
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
                <span class="sale-item">SALE</span>
                <span class="dot">•</span>
            </div>
        </div>
    </section>
    <!-- ICI COMMENCE LA SECTION 9-->
    <section class="section9 reveal">
        <div class="div1-section9">
            <div class="second-div-section9">
                <img src="Image/image12 site.webp" alt="image" width="550px" height="450px">
            </div>
            <div class="second1-div-section9" data-name="Sweat Collection"
         data-price="12000"
         data-image="Image/image12 site.webp">
                <h1>Decouvrir les sweats</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. <br> Donec cursus venenatis diam id porta. In aliquet tristique <br> felis blandit vehicula. Ut laoreet ipsum in diam tempor <br> lobortis.</p>
                <a href="#" style="text-decoration: none;">Acheter maintenant</a>
            </div>
        </div>
    </section>
    <!-- ICI COMMENCE LA SECTION 10-->
    <section class="section10 reveal">
        <div class="div1-section10">
            <div class="second1-div-section10"  data-name="Sweat Collection"
         data-price="12000"
         data-image="Image/image12 site.webp">
                <h1>Découvrir le denim</h1>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. <br> Donec cursus venenatis diam id porta. In aliquet tristique <br> felis blandit vehicula. Ut laoreet ipsum in diam tempor <br> lobortis.</p>
                <a href="#" style="text-decoration: none;">Acheter maintenant</a>
            </div>
            <div class="second-div-section10">
                <img src="Image/image13 site.webp" alt="image" width="550px" height="450px">
            </div>
        </div>
    </section>

    <!-- ICI COMMENCE LA SECTION 11-->
    <section class="section11 reveal">
        <h1> Nouveautés</h1>
        <div class="div1-section11">
            <div class="second-div-section11">
                <img src="Image/image14 site.webp" alt="image" width="370px" height="200px">
                <a href="#"><p>Le meilleur costume en lin pour homme pour l'été </p></a>
                <p class="size">When the temperature rises, it's time to swap out <br> your heavy wool suits for something more breathable <br>and lightweight. Enter the men’s linen suit – the <br>perfect...</p>
            </div>
            <div class="second1-div-section11">
                <img src="Image/image14 site.webp" alt="image" width="370px" height="200px">
                <a href="#"><p>Meilleures marques homme à petit prix</p></a>
                <p class="size">When the temperature rises, it's time to swap out <br> your heavy wool suits for something more breathable <br>and lightweight. Enter the men’s linen suit – the <br>perfect...</p>
            </div>
            <div class="second2-div-section11">
                <img src="Image/image14 site.webp" alt="image" width="370px" height="200px">
                <a href="#"><p>Le meilleur costume en lin pour homme pour l'été </p></a>
                <p class="size">When the temperature rises, it's time to swap out <br> your heavy wool suits for something more breathable <br>and lightweight. Enter the men’s linen suit – the <br>perfect...</p>
            </div>
        </div>
    </section>
    <!-- ICI COMMENCE LA SECTION12-->
    <section class="section12 reveal">
        <div class="div1-section12">
            <div class="second-div-section12">
                <img src="Image/logo10 site.svg" alt="logo">
                <p>Livraison gratuite</p>
                <p>Sed mattis sagittis placerat cras. <br> consectetur adipiscing elit. Vestibulum <br>non aliquam ex.</p>
            </div>
            <div class="second-div-section12">
                <img src="Image/logo10 site.svg" alt="logo">
                <p>TOP NOTCH SUPPORT</p>
                <p>Sed mattis sagittis placerat cras. <br> consectetur adipiscing elit. Vestibulum <br>non aliquam ex.</p>
            </div>
            <div class="second-div-section12">
                <img src="Image/logo10 site.svg" alt="logo">
                <p>SECURE PAYMENTS</p>
                <p>Sed mattis sagittis placerat cras. <br> consectetur adipiscing elit. Vestibulum <br>non aliquam ex.</p>
            </div>
        </div>
     </section>
    <!-- ICI COMMENCE LA SECTION12-->
     <footer class="site-footer">
    <div class="footer-container">
        <div class="footer-col footer-brand">
            <a href="#" class="footer-logo">
                <h1>FAB <span style="color: #007bff;">Shopping</span></h1>
            </a>
            <p class="footer-description">
                La mode durable et responsable. Découvrez nos dernières collections et nos valeurs.
            </p>
            <div class="social-links">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
            </div>
        </div>

        <div class="footer-col footer-links">
            <h3>Aide & Infos</h3>
            <ul>
                <li><a href="#">Contactez-nous</a></li>
                <li><a href="#">FAQ / Centre d'aide</a></li>
                <li><a href="#">Livraison & Retours</a></li>
                <li><a href="#">Suivre ma commande</a></li>
            </ul>
        </div>

        <div class="footer-col footer-links">
            <h3>Entreprise</h3>
            <ul>
                <li><a href="#">À Propos de nous</a></li>
                <li><a href="#">Carrières</a></li>
                <li><a href="#">Mentions Légales</a></li>
                <li><a href="#">Conditions Générales de Vente</a></li>
            </ul>
        </div>
        
        <div class="footer-col footer-payment">
            <h3>Paiement Sécurisé</h3>
            <div class="payment-icons">
                <i class="fab fa-cc-visa" aria-label="Visa"></i>
                <i class="fab fa-cc-mastercard" aria-label="Mastercard"></i>
                <i class="fab fa-cc-paypal" aria-label="PayPal"></i>
                <i class="fab fa-cc-amex" aria-label="Amex"></i>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        <p>&copy; 2024 Nom de Marque. Tous droits réservés.</p>
        <p>Conçu avec ❤️ pour un avenir plus vert.</p>
    </div>
</footer>
</body>
<script src="reveal-on-scroll.js"></script>
<!-- ========== CHATBOT LOCAL "INTELLIGENT" (AJOUTER JUSTE AVANT </body>) ========== -->
<style>
/* --- style du chatbot (autonome, n'affecte rien d'existant) --- */
#fab-chat-icon {
  position: fixed;
  right: 22px;
  bottom: 22px;
  z-index: 99999;
  width: 56px;
  height: 56px;
  background: linear-gradient(135deg,#007bff,#0056b3);
  color: #fff;
  display:flex;
  align-items:center;
  justify-content:center;
  border-radius:50%;
  cursor:pointer;
  box-shadow:0 8px 24px rgba(0,0,0,0.2);
  font-size:22px;
}
#fab-chat {
  position: fixed;
  right: 22px;
  bottom: 90px;
  width: 360px;
  max-width: calc(100% - 44px);
  height: 520px;
  background: #fff;
  border-radius: 12px;
  box-shadow: 0 10px 40px rgba(0,0,0,0.25);
  z-index: 99999;
  display: none;
  flex-direction: column;
  overflow: hidden;
  font-family: "Poppins", Arial, sans-serif;
}
#fab-chat .header {
  background: linear-gradient(135deg,#007bff,#0056b3);
  color: white;
  padding: 12px;
  display:flex;
  gap:8px;
  align-items:center;
  justify-content:space-between;
}
#fab-chat .header .title { font-weight:700; }
#fab-chat .messages {
  flex:1;
  padding:12px;
  overflow-y:auto;
  display:flex;
  flex-direction:column;
  gap:10px;
  background: linear-gradient(180deg,#ffffff,#fbfbfd);
}
.fab-bubble { max-width:80%; padding:10px 12px; border-radius:14px; line-height:1.3; }
.fab-bot { background:#f1f1f1; align-self:flex-start; color:#111; }
.fab-user { background:#007bff; color:white; align-self:flex-end; }
#fab-chat .input {
  padding:10px;
  border-top:1px solid #eee;
  display:flex;
  gap:8px;
  align-items:center;
}
#fab-chat .input input {
  flex:1; padding:10px 12px; border:1px solid #e6e6e6; border-radius:8px; outline:none;
}
#fab-chat .input button {
  background:#007bff; color:#fff; border:none; padding:9px 12px; border-radius:8px; cursor:pointer;
}
.fab-suggestion { background:#eef7ff; padding:6px 8px; border-radius:8px; font-size:13px; cursor:pointer; display:inline-block; margin-right:6px; margin-bottom:6px; }
.fab-small { font-size:12px; color:#666; margin-top:4px; }
</style>

<div id="fab-chat-icon" title="Assistance">
  💬
</div>

<div id="fab-chat" role="dialog" aria-label="Chat d'assistance">
  <div class="header">
    <div class="title">Assistance FAB Shopping</div>
    <button id="fab-close" aria-label="Fermer" style="background:none;border:none;color:white;font-size:20px;cursor:pointer">×</button>
  </div>

  <div class="messages" id="fab-messages" aria-live="polite"></div>

  <div class="input">
    <input id="fab-input" placeholder="Posez une question (ex: 'ajoute tee-shirt noir')" aria-label="Message">
    <button id="fab-send">Envoyer</button>
  </div>
</div>

<script>
/* ========== Chatbot local "intelligent" ========== */
(function(){
  // ---------- UTILITAIRES ----------
  const qs = sel => document.querySelector(sel);
  const qsa = sel => Array.from(document.querySelectorAll(sel));

  // Build product index from DOM (.product-card with data-* attributes)
  function buildProductIndex() {
    const cards = qsa('.product-card');
    const products = cards.map(card => {
      const name = (card.dataset.name || card.querySelector('.para2')?.textContent || '').trim();
      const price = parseInt(card.dataset.price) || (parseInt(card.querySelector('.current-price')?.textContent.replace(/\D/g,'')) || 0);
      const image = card.dataset.image || card.querySelector('img')?.src || '';
      return { name, price, image, card };
    }).filter(p => p.name);
    return products;
  }

  // Basic scoring: count of query words found in product name
  function scoreMatch(queryWords, prodName) {
    let score = 0;
    const name = prodName.toLowerCase();
    queryWords.forEach(w => {
      if (!w) return;
      if (name.includes(w)) score += 2;
      // partial word match
      for (let i = 3; i <= w.length; i+=3) {
        if (name.includes(w.slice(0,i))) { score += 1; break; }
      }
    });
    return score;
  }

  function findBestMatches(query, limit=5) {
    const words = query.toLowerCase().split(/\s+/).filter(Boolean);
    const products = buildProductIndex();
    const scored = products.map(p => ({ p, s: scoreMatch(words, p.name) }));
    scored.sort((a,b)=> b.s - a.s);
    const best = scored.filter(x => x.s>0).slice(0,limit).map(x=>x.p);
    return best;
  }

  // Update cart count (works with existing .cart-count if present)
  function updateCartCountVisual() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const count = cart.reduce((s,i)=>s+i.quantity,0);
    const el = qs('.cart-count');
    if (el) {
      el.textContent = count;
      el.classList.remove('bump');
      void el.offsetWidth;
      el.classList.add('bump');
    }
  }

  // Add product to localStorage cart (safe, increments if exists)
  function addProductToCart(product, qty=1) {
    if (!product || !product.name) return false;
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const existing = cart.find(i=>i.name === product.name);
    if (existing) existing.quantity += qty;
    else cart.push({ name: product.name, price: product.price, image: product.image, quantity: qty });
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCountVisual();
    return true;
  }

  // Read cart items (for displaying)
  function readCart() {
    return JSON.parse(localStorage.getItem('cart')) || [];
  }

  // ---------- UI ----------
  const chatIcon = document.getElementById('fab-chat-icon');
  const chatBox = document.getElementById('fab-chat');
  const closeBtn = document.getElementById('fab-close');
  const sendBtn = document.getElementById('fab-send');
  const inputEl = document.getElementById('fab-input');
  const messagesEl = document.getElementById('fab-messages');

  function appendBot(text, html=false) {
    const d = document.createElement('div');
    d.className = 'fab-bubble fab-bot';
    if (html) d.innerHTML = text; else d.textContent = text;
    messagesEl.appendChild(d);
    messagesEl.scrollTop = messagesEl.scrollHeight;
  }
  function appendUser(text) {
    const d = document.createElement('div');
    d.className = 'fab-bubble fab-user';
    d.textContent = text;
    messagesEl.appendChild(d);
    messagesEl.scrollTop = messagesEl.scrollHeight;
  }
  function appendSuggestions(list) {
    const wrap = document.createElement('div');
    list.forEach(t => {
      const span = document.createElement('span');
      span.className = 'fab-suggestion';
      span.textContent = t;
      span.addEventListener('click', ()=> {
        handleUserText(t);
      });
      wrap.appendChild(span);
    });
    messagesEl.appendChild(wrap);
    messagesEl.scrollTop = messagesEl.scrollHeight;
  }

  // ---------- Basic NLU (rule-based) ----------
  function parseAddIntent(text) {
    // matches: "ajoute 2 tee", "ajouter tee", "mets tee dans le panier", "add tee"
    const q = text.toLowerCase();
    const qtyMatch = q.match(/(\d+)\s*(x|fois)?\s+/);
    let qty = qtyMatch ? parseInt(qtyMatch[1]) : 1;
    // remove common verbs
    const cleaned = q.replace(/\b(ajoute|ajouter|mets|mettre|add|put|dans le panier|au panier|au cart|ajoute au panier|ajouter au panier)\b/g,'').trim();
    return { qty, cleaned };
  }

  function detectIntent(text) {
    const t = text.toLowerCase();
    if (/(bonjour|salut|bonsoir|coucou)\b/.test(t)) return 'greet';
    if (/(ajoute|ajouter|mets|mettre|ajout|add|put).*(panier|cart|panier|ajoute)/.test(t) || /\b(ajoute|ajouter|mets|mettre|add)\b/.test(t)) return 'add_to_cart';
    if (/(prix|combien|coûte|tarif)/.test(t)) return 'ask_price';
    if (/(livraison|livre|délais|délai)/.test(t)) return 'delivery';
    if (/(contact|contactez|appel|email|mail)/.test(t)) return 'contact';
    if (/(voir panier|mon panier|affiche panier|show cart)/.test(t)) return 'view_cart';
    if (/(recherche|cherche|trouve|montre|je veux|je cherche)/.test(t)) return 'search';
    if (/(aide|help|que peux|options|menu)/.test(t)) return 'help';
    // fallback to search if seems like product name
    return 'search';
  }

  // ---------- Handler ----------
  function handleUserText(text) {
    if (!text || !text.trim()) return;
    appendUser(text);
    inputEl.value = '';

    const intent = detectIntent(text);
    const products = buildProductIndex();

    if (intent === 'greet') {
      appendBot("Bonjour 👋 ! Je peux : rechercher des produits, donner le prix, ajouter un produit au panier, ou afficher le panier. Par exemple : 'cherche tee noir', 'ajoute tee noir au panier', 'prix hoodie'.");
      appendSuggestions(['cherche tee noir', 'ajoute tee noir', 'voir panier', 'livraison']);
      return;
    }

    if (intent === 'help') {
      appendBot("Exemples : 'cherche tee noir', 'ajoute hoodie gris au panier', 'prix jean', 'voir panier', 'livraison', 'contact'.");
      appendSuggestions(['cherche tee noir', 'ajoute hoodie gris au panier', 'voir panier']);
      return;
    }

    if (intent === 'delivery') {
      appendBot("Livraison : livraison gratuite à partir de 15 000 FCFA. Délais standard : 3-7 jours ouvrés. Pour livraison express, contactez-nous.");
      return;
    }

    if (intent === 'contact') {
      appendBot("Contactez-nous : 📧 contact@fabshopping.com • 📞 +33 6 12 34 56 78. Nous répondons en général sous 24h.");
      return;
    }

    if (intent === 'view_cart') {
      const cart = readCart();
      if (cart.length === 0) { appendBot("Votre panier est vide pour l'instant."); return; }
      let html = "<strong>Contenu du panier :</strong><br>";
      cart.forEach(i => html += `${i.quantity} × ${i.name} — ${ (i.price * i.quantity).toLocaleString() } FCFA<br>`);
      const total = cart.reduce((s,i)=>s + i.price * i.quantity,0);
      html += `<br><strong>Total : ${total.toLocaleString()} FCFA</strong>`;
      appendBot(html, true);
      appendSuggestions(['supprimer tee noir', 'ajoute 1 jean']);
      return;
    }

    if (intent === 'ask_price') {
      // try to find product name in text
      const matches = findBestMatches(text, 5);
      if (matches.length === 0) { appendBot("Je n'ai pas trouvé de produit correspondant. Essayez 'cherche <nom produit>'."); return; }
      const p = matches[0];
      appendBot(`${p.name} — Prix : ${p.price.toLocaleString()} FCFA`);
      appendSuggestions([`ajoute 1 ${p.name}`, `cherche ${p.name}`]);
      return;
    }

    if (intent === 'add_to_cart') {
      // parse quantity and cleaned query
      const parsed = parseAddIntent(text);
      const cleaned = parsed.cleaned;
      // try direct match by product name words
      let matches = findBestMatches(cleaned, 6);
      if (matches.length === 0) {
        // maybe user typed exact name without verbs, try raw words
        matches = findBestMatches(text,6);
      }
      if (matches.length === 0) {
        appendBot("Je n'ai pas trouvé le produit. Peux-tu préciser le nom (ex: 'ajoute tee noir') ?");
        return;
      }
      // choose best match
      const prod = matches[0];
      // Add to cart
      const ok = addProductToCart(prod, parsed.qty);
      if (ok) {
        appendBot(`${parsed.qty} × ${prod.name} ajouté au panier ✅`);
        appendSuggestions(['voir panier', 'continuer mes achats']);
      } else {
        appendBot("Impossible d'ajouter le produit, vérifiez les informations.");
      }
      return;
    }

    if (intent === 'search') {
      const query = text.toLowerCase().replace(/\b(cherche|recherche|trouve|montre|je veux|je cherche)\b/g,'').trim();
      const matches = findBestMatches(query || text, 8);
      if (matches.length === 0) {
        appendBot("Aucun produit trouvé pour cette recherche. Essayez un autre mot-clé (ex: 'tee', 'hoodie', 'denim').");
        appendSuggestions(['cherche hoodie', 'cherche denim']);
        return;
      }
      // build response with top 5
      let html = "<strong>J'ai trouvé :</strong><br>";
      matches.forEach(p => {
        html += `<div style="margin:6px 0;"><strong>${p.name}</strong><br>Prix: ${p.price.toLocaleString()} FCFA `;
        html += `<button data-action="add" data-name="${encodeURIComponent(p.name)}" style="margin-left:8px;padding:4px 8px;border-radius:6px;border:1px solid #ddd;cursor:pointer">Ajouter</button>`;
        html += `</div>`;
      });
      appendBot(html, true);
      // attach click handlers for the buttons we just added (delegation)
      setTimeout(()=> {
        messagesEl.querySelectorAll('button[data-action="add"]').forEach(b => {
          b.addEventListener('click', (ev) => {
            const name = decodeURIComponent(b.dataset.name);
            const prod = buildProductIndex().find(p => p.name === name);
            if (prod) {
              addProductToCart(prod, 1);
              appendBot(`1 × ${prod.name} ajouté au panier ✅`);
            } else {
              appendBot("Produit introuvable (erreur interne).");
            }
          });
        });
      }, 50);
      return;
    }

    // fallback
    appendBot("Désolé, je n'ai pas compris exactement. Tu peux par exemple : 'cherche tee noir', 'ajoute hoodie gris au panier', 'voir panier', 'prix jean'.");
    appendSuggestions(['cherche tee noir', 'ajoute hoodie gris', 'voir panier']);
  }

  // ---------- Wire UI ----------
  chatIcon.addEventListener('click', ()=> {
    chatBox.style.display = 'flex';
    chatIcon.style.display = 'none';
    // initial greeting if empty
    if (messagesEl.children.length === 0) {
      appendBot("Bonjour 👋 ! Je peux vous aider à trouver des produits, donner des prix et ajouter au panier. Essayez 'cherche tee' ou 'ajoute hoodie'.");
      appendSuggestions(['cherche tee', 'ajoute hoodie', 'voir panier']);
    }
  });
  closeBtn.addEventListener('click', ()=> {
    chatBox.style.display = 'none';
    chatIcon.style.display = 'flex';
  });
  sendBtn.addEventListener('click', ()=> {
    const text = inputEl.value.trim();
    if (!text) return;
    handleUserText(text);
  });
  inputEl.addEventListener('keypress', e => {
    if (e.key === 'Enter') {
      e.preventDefault();
      sendBtn.click();
    }
  });

  // Initialize cart count from existing storage
  updateCartCountVisual();
})();
</script>
<!-- ========== FIN CHATBOT ========== -->

</html>