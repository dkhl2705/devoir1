// homme.js
// Ajoute au panier via localStorage, met à jour la bulle cart-count,
// ouvre la modal "Voir" (injecte image/titre/prix), et gère les boutons Ajouter sur la card.

document.addEventListener('DOMContentLoaded', function () {
  // Utilitaires pour le panier (localStorage)
  const CART_KEY = 'fabshopping_cart_v1';

  function readCart() {
    try {
      const raw = localStorage.getItem(CART_KEY);
      return raw ? JSON.parse(raw) : [];
    } catch (e) {
      console.error('Erreur lecture panier', e);
      return [];
    }
  }

  function writeCart(cart) {
    try {
      localStorage.setItem(CART_KEY, JSON.stringify(cart));
      updateCartCount();
    } catch (e) {
      console.error('Erreur écriture panier', e);
    }
  }

  function addToCart(item) {
    const cart = readCart();
    // si même produit + même taille existe, on incrémente qty
    const existing = cart.find(ci => ci.id === item.id && ci.size === item.size);
    if (existing) {
      existing.qty = existing.qty + item.qty;
    } else {
      cart.push(item);
    }
    writeCart(cart);
  }

  function updateCartCount() {
    const countEl = document.querySelector('.cart-count');
    if (!countEl) return;
    const cart = readCart();
    const qty = cart.reduce((s, it) => s + (it.qty || 0), 0);
    countEl.textContent = qty;
  }

  // Générer un id produit simple à partir du titre + image (tu peux remplacer par un ID réel)
  function makeProductId(title, imageSrc) {
    return btoa((title + '|' + imageSrc).slice(0, 80)).replace(/=/g,'');
  }

  /* ----------------------------
     Modal handling (voir)
     ---------------------------- */
  const voirLinks = document.querySelectorAll('.product-card .btn-outline');
  const modal = document.getElementById('productModal');
  const modalImage = document.getElementById('modalImage');
  const modalTitle = document.getElementById('modalTitle');
  const modalPrice = document.getElementById('modalPrice');
  const sizeSelect = document.getElementById('sizeSelect');
  const addToCartBtn = document.getElementById('addToCartBtn');
  const modalCloseBtn = document.querySelector('.modal-close');
  const modalOverlay = document.querySelector('.modal-overlay');
  let currentProduct = null;

  function openModal(product) {
    currentProduct = product;
    modalImage.src = product.imageSrc;
    modalImage.alt = product.title;
    modalTitle.textContent = product.title;
    modalPrice.textContent = product.priceText || '';
    // reset taille par défaut
    if (sizeSelect) sizeSelect.value = 'M';
    modal.classList.add('show');
    modal.setAttribute('aria-hidden', 'false');
    // focus sur addToCart
    setTimeout(()=> addToCartBtn.focus(), 200);
  }

  function closeModal() {
    modal.classList.remove('show');
    modal.setAttribute('aria-hidden', 'true');
    currentProduct = null;
  }

  voirLinks.forEach(link => {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      const card = link.closest('.product-card');
      if (!card) return;
      const img = card.querySelector('.product-media img');
      const titleEl = card.querySelector('.product-title');
      const priceEl = card.querySelector('.product-price');
      const product = {
        imageSrc: img ? img.src : '',
        title: titleEl ? titleEl.textContent.trim() : 'Produit',
        priceText: priceEl ? priceEl.textContent.trim() : ''
      };
      openModal(product);
    });
  });

  modalCloseBtn && modalCloseBtn.addEventListener('click', closeModal);
  modalOverlay && modalOverlay.addEventListener('click', closeModal);
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && modal.classList.contains('show')) closeModal();
  });

  // Le bouton "Ajouter au panier" dans la modal
  addToCartBtn.addEventListener('click', function () {
    if (!currentProduct) return;
    const size = (sizeSelect && sizeSelect.value) ? sizeSelect.value : 'M';
    const id = makeProductId(currentProduct.title, currentProduct.imageSrc);
    const priceRaw = currentProduct.priceText || '';
    // on enregistre l'objet produit minimal
    const item = {
      id,
      title: currentProduct.title,
      priceText: priceRaw,
      image: currentProduct.imageSrc,
      size,
      qty: 1
    };
    addToCart(item);
    // Feedback rapide : fermer modal + bref message visuel (toast simple)
    closeModal();
    flashMessage('Produit ajouté au panier ✓');
  });

  /* ----------------------------
     Boutons "Ajouter" sur chaque carte (ajout direct)
     ---------------------------- */
  const addButtons = document.querySelectorAll('.product-card .btn-primary');
  addButtons.forEach(btn => {
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      const card = btn.closest('.product-card');
      if (!card) return;
      const img = card.querySelector('.product-media img');
      const titleEl = card.querySelector('.product-title');
      const priceEl = card.querySelector('.product-price');
      const product = {
        imageSrc: img ? img.src : '',
        title: titleEl ? titleEl.textContent.trim() : 'Produit',
        priceText: priceEl ? priceEl.textContent.trim() : ''
      };
      // taille par défaut M si ajout direct depuis la carte
      const id = makeProductId(product.title, product.imageSrc);
      const item = {
        id,
        title: product.title,
        priceText: product.priceText,
        image: product.imageSrc,
        size: 'M',
        qty: 1
      };
      addToCart(item);
      flashMessage('Produit ajouté au panier ✓');
    });
  });

  /* ----------------------------
     Petit toast visuel
     ---------------------------- */
  function flashMessage(text) {
    const msg = document.createElement('div');
    msg.textContent = text;
    msg.style.position = 'fixed';
    msg.style.right = '18px';
    msg.style.bottom = '18px';
    msg.style.background = 'rgba(0,0,0,0.8)';
    msg.style.color = '#fff';
    msg.style.padding = '10px 14px';
    msg.style.borderRadius = '8px';
    msg.style.zIndex = 9999;
    msg.style.fontSize = '14px';
    msg.style.boxShadow = '0 6px 18px rgba(2,6,23,0.4)';
    document.body.appendChild(msg);
    setTimeout(() => {
      msg.style.transition = 'opacity .4s';
      msg.style.opacity = '0';
      setTimeout(()=> msg.remove(), 420);
    }, 1100);
  }

  // au chargement, mettre à jour la bulle
  updateCartCount();
});
// homme.js - remplace ton fichier existant par ceci
(function(){
  const CART_KEY = 'fabshopping_cart_v1';

  // ---------- helpers panier ----------
  function readCart(){
    try { return JSON.parse(localStorage.getItem(CART_KEY)) || []; }
    catch(e){ console.error('readCart', e); return []; }
  }
  function writeCart(cart){
    try {
      localStorage.setItem(CART_KEY, JSON.stringify(cart));
      updateCartCount();
    } catch(e){ console.error('writeCart', e); }
  }
  function addToCartItem(item){
    const cart = readCart();
    const same = cart.find(i => i.id === item.id && i.size === item.size);
    if(same) same.qty = (same.qty || 1) + (item.qty || 1);
    else cart.push(item);
    writeCart(cart);
  }
  function updateCartCount(){
    const el = document.querySelector('.cart-count');
    if(!el) return;
    const cart = readCart();
    const total = cart.reduce((s,i)=>s + (i.qty||0),0);
    el.textContent = total;
  }
  function makeId(title, src){
    return btoa((title + '|' + src).slice(0,80)).replace(/=/g,'');
  }

  // ---------- modal creation (si pas déjà présent) ----------
  function ensureModalExists(){
    if(document.getElementById('productModal')) return;
    const overlay = document.createElement('div');
    overlay.className = 'modal-overlay';
    overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.5);display:none;align-items:center;justify-content:center;z-index:10000;';
    overlay.id = 'modalOverlay';

    const modal = document.createElement('div');
    modal.id = 'productModal';
    modal.className = 'product-modal';
    modal.setAttribute('aria-hidden','true');
    modal.style.cssText = 'width:92%;max-width:900px;background:#fff;border-radius:12px;box-shadow:0 20px 60px rgba(2,6,23,0.3);overflow:hidden;display:none;z-index:10001;font-family:inherit;';

    modal.innerHTML = `
      <button class="modal-close" aria-label="Fermer" style="position:absolute;right:12px;top:12px;background:#111;color:#fff;border:0;border-radius:6px;padding:6px 8px;cursor:pointer;z-index:2">✕</button>
      <div style="display:flex;flex-wrap:wrap;gap:20px;padding:20px;">
        <div style="flex:1 1 320px;display:flex;align-items:center;justify-content:center;">
          <img id="modalImage" src="" alt="" style="max-width:100%;max-height:420px;object-fit:contain;border-radius:8px;">
        </div>
        <div style="flex:1 1 260px;display:flex;flex-direction:column;gap:12px;">
          <h2 id="modalTitle" style="margin:0 0 6px 0;font-size:20px"></h2>
          <div id="modalPrice" style="color:#6b7280;font-weight:600"></div>
          <p id="modalDesc" style="color:#374151;margin:6px 0 12px 0"></p>
          <label style="font-size:14px">Taille</label>
          <select id="sizeSelect" style="padding:8px;border-radius:8px;border:1px solid #e5e7eb;width:120px">
            <option value="XS">XS</option>
            <option value="S">S</option>
            <option value="M" selected>M</option>
            <option value="L">L</option>
            <option value="XL">XL</option>
          </select>
          <div style="display:flex;gap:10px;margin-top:12px">
            <button id="addToCartBtn" style="background:#0ea5a4;color:#fff;border:0;padding:10px 14px;border-radius:10px;cursor:pointer">Ajouter au panier</button>
            <button id="goToCartBtn" style="background:transparent;border:1px solid #e6e6e6;padding:10px 14px;border-radius:10px;cursor:pointer">Voir le panier</button>
          </div>
        </div>
      </div>
    `;

    overlay.appendChild(modal);
    document.body.appendChild(overlay);

    // styles pour l'affichage (classe .show)
    const style = document.createElement('style');
    style.innerHTML = `
      .modal-overlay.show { display:flex; }
      .product-modal.show { display:block; transform: translateY(0); animation: modalIn .25s ease both; }
      @keyframes modalIn { from { transform: translateY(12px); opacity:0 } to { transform: translateY(0); opacity:1 } }
    `;
    document.head.appendChild(style);
  }

  // ---------- modal control ----------
  function openModal(product){
    ensureModalExists();
    const overlay = document.getElementById('modalOverlay');
    const modal = document.getElementById('productModal');
    const img = document.getElementById('modalImage');
    const title = document.getElementById('modalTitle');
    const price = document.getElementById('modalPrice');
    const desc = document.getElementById('modalDesc');
    const size = document.getElementById('sizeSelect');

    img.src = product.imageSrc || '';
    img.alt = product.title || 'Produit';
    title.textContent = product.title || '';
    price.textContent = product.priceText || '';
    desc.textContent = product.desc || '';
    if(size) size.value = 'M';

    overlay.classList.add('show');
    modal.classList.add('show');
    modal.setAttribute('aria-hidden','false');

    // stocker product courant sur le modal DOM pour usage lors de l'ajout
    modal._currentProduct = product;
  }

  function closeModal(){
    const overlay = document.getElementById('modalOverlay');
    const modal = document.getElementById('productModal');
    if(!overlay || !modal) return;
    overlay.classList.remove('show');
    modal.classList.remove('show');
    modal.setAttribute('aria-hidden','true');
    modal._currentProduct = null;
  }

  // ---------- wiring buttons and behavior ----------
  function setupHandlers(){
    ensureModalExists();
    const overlay = document.getElementById('modalOverlay');
    const modal = document.getElementById('productModal');
    const closeBtn = modal.querySelector('.modal-close');
    const addBtn = document.getElementById('addToCartBtn');
    const goCartBtn = document.getElementById('goToCartBtn');
    const sizeSelect = document.getElementById('sizeSelect');

    // fermer
    closeBtn.addEventListener('click', closeModal);
    overlay.addEventListener('click', function(e){
      if(e.target === overlay) closeModal();
    });
    document.addEventListener('keydown', function(e){
      if(e.key === 'Escape') closeModal();
    });

    // ajouter depuis modal
    addBtn.addEventListener('click', function(){
      const product = modal._currentProduct;
      if(!product) return;
      const size = sizeSelect ? sizeSelect.value : 'M';
      const id = makeId(product.title || '', product.imageSrc || '');
      const item = {
        id,
        title: product.title || '',
        priceText: product.priceText || '',
        image: product.imageSrc || '',
        size,
        qty: 1
      };
      addToCartItem(item);
      flash('Ajouté au panier ✓');
      closeModal();
    });

    // aller au panier
    goCartBtn.addEventListener('click', function(){
      window.location.href = 'panier.php';
    });

    // bouton Ajouter direct sur la carte
    const addBtns = document.querySelectorAll('.product-card .btn-primary');
    addBtns.forEach(b=>{
      b.addEventListener('click', function(e){
        e.preventDefault();
        const card = b.closest('.product-card');
        if(!card) return;
        const img = card.querySelector('.product-media img');
        const title = card.querySelector('.product-title');
        const price = card.querySelector('.product-price');
        const product = {
          imageSrc: img ? img.src : '',
          title: title ? title.textContent.trim() : 'Produit',
          priceText: price ? price.textContent.trim() : ''
        };
        const id = makeId(product.title, product.imageSrc);
        const item = { id, title: product.title, priceText: product.priceText, image: product.imageSrc, size: 'M', qty: 1 };
        addToCartItem(item);
        flash('Ajouté au panier ✓');
      });
    });

    // bouton Voir (ouvre modal)
    const voirLinks = document.querySelectorAll('.product-card .btn-outline');
    voirLinks.forEach(link=>{
      link.addEventListener('click', function(e){
        e.preventDefault();
        const card = link.closest('.product-card');
        if(!card) return;
        const img = card.querySelector('.product-media img');
        const title = card.querySelector('.product-title');
        const price = card.querySelector('.product-price');
        const product = {
          imageSrc: img ? img.src : '',
          title: title ? title.textContent.trim() : 'Produit',
          priceText: price ? price.textContent.trim() : '',
          desc: '' // si tu veux, tu peux lire une description depuis le DOM
        };
        openModal(product);
      });
    });
  }

  // ---------- petit toast ----------
  function flash(text){
    const m = document.createElement('div');
    m.textContent = text;
    m.style.cssText = 'position:fixed;right:20px;bottom:20px;background:#111;color:#fff;padding:10px 12px;border-radius:8px;z-index:99999;box-shadow:0 8px 30px rgba(2,6,23,0.4)';
    document.body.appendChild(m);
    setTimeout(()=> m.style.opacity='0',900);
    setTimeout(()=> m.remove(),1400);
  }

  // ---------- init ----------
  document.addEventListener('DOMContentLoaded', function(){
    try {
      ensureModalExists();
      setupHandlers();
      updateCartCount();
      // small safety: if new cards are added later (AJAX), tu peux rappeler setupHandlers()
      // console.log('homme.js initialisé - modal ready');
    } catch(e){
      console.error('Erreur initialisation homme.js', e);
    }
  });

})();
