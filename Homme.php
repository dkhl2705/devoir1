<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>FAB Shopping — Hommes</title>
  <!-- garde tes feuilles existantes -->
  <link rel="stylesheet" href="Homme.css" />
  <link rel="stylesheet" href="accueil.css">
  <!-- notre fichier CSS (nouveau/complémentaire) -->
  <link rel="stylesheet" href="homme.css">
</head>
<body>
  <!-- HEADER -->
  <header>
        <div class="first-div">
            <div class="second-div1">
              <nav>
                 <ul>
                    <li><button style="border: none; background-color: white;"><img src="Image/logo3 site.png" alt="logo" width="30px" height="30px"></button></li>
                   <li ><a href="accueil.php">accueil</a></li>
                   <li><a href="HOMME.php">Hommes</a></li>
                   <li><a href="FEMME.php">Femmes</a></li>
                   <li><a href="#">Themes</a></li>
                   <li><a href="pages.php">pages</a></li>
                   <li><a href="collections.php">Collections</a></li>
                 </ul>
                 <h1> FAB <span style="color: blue;"> Shopping</span></h1>
            </div>
            <div class="second-div2">
                <form action="">
                    <input type="text"  placeholder="🔍  Rechercher" >
                </form>
                <a href="panier.php" class="cart-icon" id="cartIcon"><img src="Image/logo2 site.png" alt="logo" width="20px" height="20px" class ="img"><span class="cart-count">0</span></a>
            </div>
        </div>
    </header>

  <!-- HERO (inspiré de ta page d'accueil) -->
  <section class="hero ">
    <div class=" hero-inner">
      <div class="hero-text"> 
        <img src="Image/image46 site.webp" alt="image" width="100%" height="500em">
                 <div class="supperpose">  <h1>Nouveautés Hommes : trouvez votre signature.</h1>
        </div>
      <div class="hero-cta">
        <a href="produit" class="btn-primary">Découvrir</a>
        <a href="#produit" class="btn-outline">Collections</a>
      </div>
    </div>
  </section>

  <!-- (TOUT LE RESTE DE TON HTML EST CONSERVÉ EXACTEMENT) -->
  <!-- GRILLE PRODUITS -->
  
  <section class="produit ">
  <p class="para1">Oversize-Confort & Style</p>
     
  <main id="produit" class=" container produits-grid">
     
   
    <!-- Card produit (duplique / adapte autant que nécessaire) -->
    <article class="product-card"data-id="1">
       <div class="product-media">
        <span class="badge-discount">-20%</span>
        <img src="Image/image1 site.webp " alt="Oversize Tee black" />
      </div>
      <div class="product-body">
        <h3 class="product-title">Oversize Tee - black</h3>
        <p class="product-price"><span class="old">5 000 FCFA</span> <strong>4 000 FCFA</strong></p>
        <div class="product-actions">
          <a class="btn-outline" href="produit.html">Voir</a>
          <button class="btn-primary">Ajouter</button>
        </div>
      </div>
    </article>

    <article class="product-card" data-id="1">
      <div class="product-media">
        <span class="badge-discount">-20%</span>
        <img src="Image/image2 site.webp" alt="Oversize Tee beige" />
      </div>
      <div class="product-body">
        <h3 class="product-title">Oversize Tee - beige</h3>
        <p class="product-price"><span class="old">5 000 FCFA</span> <strong>4 000 FCFA</strong></p>
        <div class="product-actions">
          <a class="btn-outline" href="produit.html">Voir</a>
          <button class="btn-primary">Ajouter</button>
        </div>
      </div>
    </article>

    <article class="product-card" data-id="1">
      <div class="product-media">
        <span class="badge-discount">-20%</span>
        <img src="Image/image3 site.webp" alt="Oversize Tee mauve" />
      </div>
      <div class="product-body">
        <h3 class="product-title">Oversize Tee - mauve</h3>
        <p class="product-price"><span class="old">5 000 FCFA</span> <strong>4 000 FCFA</strong></p>
        <div class="product-actions">
          <a class="btn-outline" href="produit.html">Voir</a>
          <button class="btn-primary">Ajouter</button>
        </div>
      </div>
    </article>

   
     <article class="product-card" data-id="1">
      <div class="product-media">
        <span class="badge-discount">-20%</span>
        <img src="Image/image5 site.webp" alt="Oversize Tee white" />
      </div>
      <div class="product-body">
        <h3 class="product-title">Oversize Tee - white</h3>
        <p class="product-price"><span class="old">5 000 FCFA</span> <strong>4 000 FCFA</strong></p>
        <div class="product-actions">
          <a class="btn-outline" href="produit.html">Voir</a>
          <button class="btn-primary">Ajouter</button>
        </div>
      </div>
    </article>
    
      <article class="product-card" data-id="1">
      <div class="product-media">
        <span class="badge-discount">-20%</span>
        <img src="Image/image4 site.webp" alt="Oversize Tee white" />
      </div>
      <div class="product-body">
        <h3 class="product-title">Oversize Tee - white</h3>
        <p class="product-price"><span class="old">5 000 FCFA</span> <strong>4 000 FCFA</strong></p>
        <div class="product-actions">
          <a class="btn-outline" href="produit.html">Voir</a>
          <button class="btn-primary">Ajouter</button>
        </div>
      </div>
    </article>
      <article class="product-card" data-id="1">
      <div class="product-media">
        <span class="badge-discount">-20%</span>
        <img src="Image/image41 site.webp" alt="Oversize Tee white" />
      </div>
      <div class="product-body">
        <h3 class="product-title">Oversize Tee - white</h3>
        <p class="product-price"><span class="old">5 000 FCFA</span> <strong>4 000 FCFA</strong></p>
        <div class="product-actions">
          <a class="btn-outline" href="produit.html">Voir</a>
          <button class="btn-primary">Ajouter</button>
        </div>
      </div>
    </article>
      <article class="product-card" data-id="1">
      <div class="product-media">
        <span class="badge-discount">-20%</span>
        <img src="Image/image7 site.webp" alt="Oversize Tee white" />
      </div>
      <div class="product-body">
        <h3 class="product-title">Oversize Tee - white</h3>
        <p class="product-price"><span class="old">5 000 FCFA</span> <strong>4 000 FCFA</strong></p>
        <div class="product-actions">
          <a class="btn-outline" href="produit.html">Voir</a>
          <button class="btn-primary">Ajouter</button>
        </div>
      </div>
    </article>
      <article class="product-card" data-id="1">
      <div class="product-media">
        <span class="badge-discount">-20%</span>
        <img src="Image/image24 site.webp" alt="Oversize Tee white" />
      </div>
      <div class="product-body">
        <h3 class="product-title">Oversize Tee - white</h3>
        <p class="product-price"><span class="old">5 000 FCFA</span> <strong>4 000 FCFA</strong></p>
        <div class="product-actions">
          <a class="btn-outline" href="produit.html">Voir</a>
          <button class="btn-primary">Ajouter</button>
        </div>
      </div>
    </article>


    <!-- Ajoute d'autres cards ici -->
  </main>
</section>
<!-- (LES AUTRES SECTIONS RESTENT TELLES QUELLES — JE NE CHANGE RIEN) -->
<!-- ... (le reste de ton HTML — sections produit1, produit2, produit3, footer, etc.) ... -->

<!-- -------------------------
    MODAL (popup produit) — inséré sans supprimer quoi que ce soit d'autre
   ------------------------- -->
<div id="productModal" class="modal" aria-hidden="true">
  <div class="modal-overlay" data-close="true"></div>
  <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <button class="modal-close" aria-label="Fermer la fenêtre">✕</button>
    <div class="modal-grid">
      <div class="modal-image-wrap">
        <img id="modalImage" src="" alt="Produit" />
      </div>
      <div class="modal-info">
        <h2 id="modalTitle">Titre produit</h2>
        <p id="modalPrice">Prix</p>
        <div class="modal-size">
          <label for="sizeSelect">Taille</label>
          <select id="sizeSelect">
            <option value="S">S</option>
            <option value="M" selected>M</option>
            <option value="L">L</option>
            <option value="XL">XL</option>
          </select>
        </div>
        <div class="modal-actions">
          <button id="addToCartBtn" class="btn-primary">Ajouter au panier</button>
          <a id="goToCartLink" href="panier.php" class="btn-outline">Aller au panier</a>
        </div>
        <p class="modal-note">Sélectionnez la taille puis cliquez sur "Ajouter au panier".</p>
      </div>
    </div>
  </div>
</div>

  <!-- footer (inchangé) -->
  <<footer class="site-footer">
    <div class="footer-container">
        <div class="footer-col footer-brand">
            <a href="#" class="footer-logo">
                <h1>FAB <span style="color: b;">Shopping</span></h1>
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
<script src="cart-scripts.js" defer></script>
<script>
  // Exemple rapide ouverture popup
document.querySelectorAll('.btn-outline').forEach(btn=>{
    btn.addEventListener('click', e=>{
        e.preventDefault();
        const card = btn.closest('.product-card');
        const modal = document.getElementById('productModal');
        modal.querySelector('#modalImage').src = card.querySelector('img').src;
        modal.querySelector('#modalTitle').textContent = card.querySelector('.product-title').textContent;
        modal.querySelector('#modalPrice').textContent = card.querySelector('.product-price strong').textContent;

        modal.style.display = 'flex';
        modal.style.animation = 'rotateIn 0.5s forwards';
    });
});

document.querySelector('.modal-close').addEventListener('click', ()=>{
    const modal = document.getElementById('productModal');
    modal.style.display='none';
});

</script>
</body>
</html>
