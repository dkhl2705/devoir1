<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Collections — FAB Shopping</title>
  <link rel="stylesheet" href="collection.css">
</head>
<body>
  <header class="site-header">
    <div class="wrap">
      <h1 class="brand">FAB <span>Shopping</span></h1>
      <nav class="top-nav">
        <a href="accueil.php">Accueil</a>
        <a href="collections.html" class="active">Collections</a>
        <a href="panier.php" id="cartLink">Panier (<span id="cartCount">0</span>)</a>
      </nav>
    </div>
  </header>

  <main class="main">
    <section class="hero">
      <div class="wrap">
        <h2>Nos Collections</h2>
        <p>Filtrez par catégorie — découvrez toutes les pièces que vous m'avez envoyées.</p>
      </div>
    </section>

    <section class="filters wrap">
      <button class="filter-btn active" data-filter="all">Tout</button>
      <button class="filter-btn" data-filter="homme">Homme</button>
      <button class="filter-btn" data-filter="femme">Femme</button>
      <button class="filter-btn" data-filter="robes">Robes</button>
      <button class="filter-btn" data-filter="soiree">Soirée</button>
      <button class="filter-btn" data-filter="boho">Boho</button>
      <input id="searchInput" placeholder="Rechercher un produit..." aria-label="Recherche produit">
    </section>

    <section class="products wrap" id="productsGrid">
      <!-- ===== HOMME (section4) ===== -->
      <article class="card" data-category="homme" data-name="Oversize Tee-black" data-price="4000" data-image="Image/image20 site.webp">
        <div class="media">
          <img src="Image/image20 site.webp" alt="Oversize Tee-black">
          <span class="badge">-20%</span>
        </div>
        <div class="body">
          <h3>Oversize Tee - black</h3>
          <p class="price"><del>5 000 FCFA</del> <strong>4 000 FCFA</strong></p>
          <div class="actions">
            <button class="btn view-btn">Voir</button>
            <button class="btn add-btn">Ajouter</button>
          </div>
        </div>
      </article>

      <article class="card" data-category="homme" data-name="PURE COTTON HEAVYWEIGHT T-SHIRT" data-price="4000" data-image="Image/image1 site.webp">
        <div class="media">
          <img src="Image/image1 site.webp" alt="PURE COTTON HEAVYWEIGHT T-SHIRT">
          <span class="badge">-20%</span>
        </div>
        <div class="body">
          <h3>PURE COTTON HEAVYWEIGHT T-SHIRT</h3>
          <p class="price"><del>5 000 FCFA</del> <strong>4 000 FCFA</strong></p>
          <div class="actions">
            <button class="btn view-btn">Voir</button>
            <button class="btn add-btn">Ajouter</button>
          </div>
        </div>
      </article>

      <article class="card" data-category="homme" data-name="OVERSIZED TEE - PEARL PINK" data-price="4000" data-image="Image/image4 site.webp">
        <div class="media">
          <img src="Image/image4 site.webp" alt="OVERSIZED TEE - PEARL PINK">
          <span class="badge">-20%</span>
        </div>
        <div class="body">
          <h3>OVERSIZED TEE - PEARL PINK</h3>
          <p class="price"><del>5 000 FCFA</del> <strong>4 000 FCFA</strong></p>
          <div class="actions">
            <button class="btn view-btn">Voir</button>
            <button class="btn add-btn">Ajouter</button>
          </div>
        </div>
      </article>

      <article class="card" data-category="homme" data-name="LOOSE FIT CREW-NECK COTTON T-SHIRT" data-price="4000" data-image="Image/image24 site.webp">
        <div class="media">
          <img src="Image/image24 site.webp" alt="LOOSE FIT CREW-NECK COTTON T-SHIRT">
          <span class="badge">-20%</span>
        </div>
        <div class="body">
          <h3>LOOSE FIT CREW-NECK COTTON T-SHIRT</h3>
          <p class="price"><del>5 000 FCFA</del> <strong>4 000 FCFA</strong></p>
          <div class="actions">
            <button class="btn view-btn">Voir</button>
            <button class="btn add-btn">Ajouter</button>
          </div>
        </div>
      </article>

      <!-- ===== Collections images (section6) - showcase only ===== -->
      <article class="card" data-category="mixed" data-name="Collection 5" data-price="0" data-image="Image/image5 site.webp">
        <div class="media"><img src="Image/image5 site.webp" alt=""></div>
        <div class="body"><h3>Collection</h3><p class="price">—</p></div>
      </article>
      <article class="card" data-category="mixed" data-name="Collection 6" data-price="0" data-image="Image/image6 site.webp">
        <div class="media"><img src="Image/image6 site.webp" alt=""></div>
        <div class="body"><h3>Collection</h3><p class="price">—</p></div>
      </article>
      <article class="card" data-category="mixed" data-name="Collection 7" data-price="0" data-image="Image/image7 site.webp">
        <div class="media"><img src="Image/image7 site.webp" alt=""></div>
        <div class="body"><h3>Collection</h3><p class="price">—</p></div>
      </article>

      <!-- ===== FEMME (section7 + duplicates) ===== -->
      <article class="card" data-category="femme" data-name="TRENDY CASUAL PULLOVER HOODIE FOR WOMAN" data-price="4000" data-image="Image/image8 site.webp">
        <div class="media"><img src="Image/image8 site.webp" alt=""></div>
        <div class="body">
          <h3>TRENDY CASUAL PULLOVER HOODIE FOR WOMAN</h3>
          <p class="price"><del>5 000 FCFA</del> <strong>4 000 FCFA</strong></p>
          <div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div>
        </div>
      </article>

      <article class="card" data-category="femme" data-name="OVERSIZE LINEN SHIRT" data-price="4000" data-image="Image/image9 site.webp">
        <div class="media"><img src="Image/image9 site.webp" alt=""></div>
        <div class="body">
          <h3>OVERSIZE LINEN SHIRT</h3>
          <p class="price"><del>5 000 FCFA</del> <strong>4 000 FCFA</strong></p>
          <div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div>
        </div>
      </article>

      <!-- Many other product cards from your data (converted to use Image/ or photo/ paths) -->
      <!-- I'll include them all — be sûr que les fichiers existent avec ces noms dans Image/ ou photo/ -->
      <!-- Small note: filenames from your paste with backslashes or spaces were normalized to forward slashes and left as-is for exact matching. -->

      <!-- extra image cards (from your long list) -->
      <article class="card" data-category="femme" data-name="Oversize Tee - black (img1)" data-price="4000" data-image="Image/image1 site.webp">
        <div class="media"><img src="Image/image1 site.webp" alt=""></div>
        <div class="body"><h3>Oversize Tee - black</h3><p class="price"><del>5 000</del> <strong>4 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <article class="card" data-category="femme" data-name="Oversize Tee - beige" data-price="4000" data-image="Image/image2 site.webp">
        <div class="media"><img src="Image/image2 site.webp" alt=""></div>
        <div class="body"><h3>Oversize Tee - beige</h3><p class="price"><del>5 000</del> <strong>4 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <article class="card" data-category="femme" data-name="Oversize Tee - mauve" data-price="4000" data-image="Image/image3 site.webp">
        <div class="media"><img src="Image/image3 site.webp" alt=""></div>
        <div class="body"><h3>Oversize Tee - mauve</h3><p class="price"><del>5 000</del> <strong>4 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <article class="card" data-category="femme" data-name="Oversize Tee - white (img5)" data-price="4000" data-image="Image/image5 site.webp">
        <div class="media"><img src="Image/image5 site.webp" alt=""></div>
        <div class="body"><h3>Oversize Tee - white</h3><p class="price"><del>5 000</del> <strong>4 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <article class="card" data-category="femme" data-name="Oversize Tee - white (img4)" data-price="4000" data-image="Image/image4 site.webp">
        <div class="media"><img src="Image/image4 site.webp" alt=""></div>
        <div class="body"><h3>Oversize Tee - white</h3><p class="price"><del>5 000</del> <strong>4 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <article class="card" data-category="femme" data-name="Oversize Tee - alt" data-price="4000" data-image="Image/image41 site.webp">
        <div class="media"><img src="Image/image41 site.webp" alt=""></div>
        <div class="body"><h3>Oversize Tee</h3><p class="price"><del>5 000</del> <strong>4 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <article class="card" data-category="femme" data-name="Img7" data-price="4000" data-image="Image/image7 site.webp">
        <div class="media"><img src="Image/image7 site.webp" alt=""></div>
        <div class="body"><h3>Oversize Tee</h3><p class="price"><del>5 000</del> <strong>4 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <!-- ===== Additional product groups from your "article" lists (photo/...) ===== -->
      <article class="card" data-category="femme" data-name="Classic White Crop Top" data-price="4000" data-image="Image/image33 site.webp">
        <div class="media"><img src="Image/image33 site.webp" alt=""></div>
        <div class="body"><h3>Classic White Crop Top</h3><p class="price"><del>5 000</del> <strong>4 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <article class="card" data-category="femme" data-name="Beige V-Neck Top" data-price="4000" data-image="Image/image34 site.webp">
        <div class="media"><img src="Image/image34 site.webp" alt=""></div>
        <div class="body"><h3>Beige V-Neck Top</h3><p class="price"><del>5 000</del> <strong>4 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <article class="card" data-category="femme" data-name="White Off-Shoulder Top" data-price="4000" data-image="Image/image35 site.webp">
        <div class="media"><img src="Image/image35 site.webp" alt=""></div>
        <div class="body"><h3>White Off-Shoulder Top</h3><p class="price"><del>5 000</del> <strong>4 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <!-- photo/ group (tops, dresses, soiree...) -->
      <article class="card" data-category="femme" data-name="Red Sporty Crop Jersey" data-price="4000" data-image="photo/IMG-20250605-WA0096.jpg">
        <div class="media"><img src="photo/IMG-20250605-WA0096.jpg" alt=""></div>
        <div class="body"><h3>Red Sporty Crop Jersey</h3><p class="price"><del>5 000</del> <strong>4 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <article class="card" data-category="femme" data-name="Soft Pink Crop Top" data-price="4000" data-image="photo/axsaa.png">
        <div class="media"><img src="photo/axsaa.png" alt=""></div>
        <div class="body"><h3>Soft Pink Crop Top</h3><p class="price"><del>5 000</del> <strong>4 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <article class="card" data-category="femme" data-name="Aqua Fit Top" data-price="4000" data-image="photo/acsa.png">
        <div class="media"><img src="photo/acsa.png" alt=""></div>
        <div class="body"><h3>Aqua Fit Top</h3><p class="price"><del>5 000</del> <strong>4 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <article class="card" data-category="femme" data-name="Royal Blue Sleeveless Top" data-price="4000" data-image="photo/acca.png">
        <div class="media"><img src="photo/acca.png" alt=""></div>
        <div class="body"><h3>Royal Blue Sleeveless Top</h3><p class="price"><del>5 000</del> <strong>4 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <article class="card" data-category="femme" data-name="Checkered Retro Top" data-price="4000" data-image="photo/IMG-20250612-WA0240.jpg">
        <div class="media"><img src="photo/IMG-20250612-WA0240.jpg" alt=""></div>
        <div class="body"><h3>Checkered Retro Top</h3><p class="price"><del>5 000</del> <strong>4 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <!-- ===== Dresses (produit1) ===== -->
      <article class="card" data-category="robes" data-name="Royal Blue Dress" data-price="5000" data-image="photo/IMG-20250612-WA0672.jpg">
        <div class="media"><img src="photo/IMG-20250612-WA0672.jpg" alt=""></div>
        <div class="body"><h3>Royal Blue Dress</h3><p class="price"><del>6 000</del> <strong>5 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <article class="card" data-category="robes" data-name="Sunset Yellow Dress" data-price="5000" data-image="photo/IMG-20250612-WA0673.jpg">
        <div class="media"><img src="photo/IMG-20250612-WA0673.jpg" alt=""></div>
        <div class="body"><h3>Sunset Yellow Dress</h3><p class="price"><del>6 000</del> <strong>5 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <!-- ===== Soirée (produit2) ===== -->
      <article class="card" data-category="soiree" data-name="Blue Classic - Tank" data-price="5000" data-image="photo/soiree1.png">
        <div class="media"><img src="photo/soiree1.png" alt=""></div>
        <div class="body"><h3>Blue Classic - Tank</h3><p class="price"><del>6 000</del> <strong>5 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <article class="card" data-category="soiree" data-name="Street Logo - Tank" data-price="5000" data-image="photo/soiree2.png">
        <div class="media"><img src="photo/soiree2.png" alt=""></div>
        <div class="body"><h3>Street Logo - Tank</h3><p class="price"><del>6 000</del> <strong>5 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <!-- ===== Boho (produit4) ===== -->
      <article class="card" data-category="boho" data-name="Blue Classic - Boho" data-price="5000" data-image="photo/8.png.jpg">
        <div class="media"><img src="photo/8.png.jpg" alt=""></div>
        <div class="body"><h3>Blue Classic - Boho</h3><p class="price"><del>6 000</del> <strong>5 000</strong></p><div class="actions"><button class="btn view-btn">Voir</button><button class="btn add-btn">Ajouter</button></div></div>
      </article>

      <!-- add any other cards similarly... you've provided many names and paths above; they are all included above as separate cards -->
    </section>
  </main>

  <!-- PRODUCT MODAL -->
  <div id="productModal" class="modal" aria-hidden="true">
    <div class="modal-inner">
      <button class="modal-close" aria-label="Fermer">✕</button>
      <div class="modal-content">
        <img id="modalImage" src="" alt="Produit">
        <div class="modal-info">
          <h2 id="modalTitle"></h2>
          <p id="modalPrice"></p>
          <label>Taille:
            <select id="modalSize">
              <option>S</option><option>M</option><option>L</option><option>XL</option>
            </select>
          </label>
          <div class="modal-actions">
            <button id="modalAdd" class="btn btn-primary">Ajouter au panier</button>
            <a href="panier.php" class="btn btn-outline">Voir le panier</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="colection.js"></script>
</body>
</html>
