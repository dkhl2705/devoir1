// collections.js
document.addEventListener('DOMContentLoaded', () => {
  const filterBtns = Array.from(document.querySelectorAll('.filter-btn'));
  const cards = Array.from(document.querySelectorAll('.products .card'));
  const searchInput = document.getElementById('searchInput');
  const cartCountEl = document.getElementById('cartCount');

  // init cart count
  function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('fab_cart') || '[]');
    const qty = cart.reduce((s,i)=> s + (i.quantity||1), 0);
    cartCountEl.textContent = qty;
  }
  updateCartCount();

  // filter logic
  function applyFilter(filter) {
    cards.forEach(card => {
      const cat = card.dataset.category || 'mixed';
      const name = (card.dataset.name || card.querySelector('h3')?.textContent || '').toLowerCase();
      const query = searchInput.value.trim().toLowerCase();
      const matchesCategory = filter === 'all' ? true : cat === filter;
      const matchesSearch = !query || name.includes(query);
      if (matchesCategory && matchesSearch) {
        card.classList.remove('hide');
        // animation: fade/slide in
        card.style.transition = 'opacity .45s ease, transform .45s ease';
        card.style.opacity = '1';
        card.style.transform = 'translateY(0)';
      } else {
        card.classList.add('hide');
        card.style.opacity = '0';
        card.style.transform = 'translateY(10px)';
      }
    });
  }

  // wire filter buttons
  filterBtns.forEach(btn => {
    btn.addEventListener('click', (e) => {
      filterBtns.forEach(b=>b.classList.remove('active'));
      btn.classList.add('active');
      const f = btn.dataset.filter;
      applyFilter(f);
      // small flourish: animate visible cards
      const visible = document.querySelectorAll('.products .card:not(.hide)');
      visible.forEach((c,i)=>{
        c.style.opacity = 0;
        c.style.transform = 'translateY(10px)';
        setTimeout(()=>{ c.style.opacity = 1; c.style.transform='translateY(0)'; }, 90 * i);
      });
    });
  });

  // search input
  searchInput.addEventListener('input', () => {
    const active = document.querySelector('.filter-btn.active')?.dataset.filter || 'all';
    applyFilter(active);
  });

  // view / add buttons
  const modal = document.getElementById('productModal');
  const modalImage = document.getElementById('modalImage');
  const modalTitle = document.getElementById('modalTitle');
  const modalPrice = document.getElementById('modalPrice');
  const modalSize = document.getElementById('modalSize');
  const modalAdd = document.getElementById('modalAdd');

  let currentProduct = null;

  function openModalForCard(card) {
    const name = card.dataset.name || card.querySelector('h3')?.textContent;
    const price = card.dataset.price || '';
    const img = card.dataset.image || card.querySelector('img')?.src;
    currentProduct = { name, price: Number(price)||0, img };

    modalImage.src = img;
    modalTitle.textContent = name;
    modalPrice.textContent = price ? `${Number(price).toLocaleString()} FCFA` : '';
    modal.classList.add('show');
    modal.setAttribute('aria-hidden','false');
  }

  // attach handlers
  document.querySelectorAll('.view-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const card = e.target.closest('.card');
      openModalForCard(card);
    });
  });

  document.querySelectorAll('.add-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const card = e.target.closest('.card');
      // optionally open modal or add directly
      openModalForCard(card);
    });
  });

  // modal controls
  modal.querySelector('.modal-close').addEventListener('click', closeModal);
  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  function closeModal() {
    modal.classList.remove('show');
    modal.setAttribute('aria-hidden','true');
  }

  // add to cart from modal
  modalAdd.addEventListener('click', () => {
    if (!currentProduct) return;
    const size = modalSize.value || 'M';
    const cart = JSON.parse(localStorage.getItem('fab_cart') || '[]');
    // try to merge by name + size
    const existing = cart.find(i => i.name === currentProduct.name && i.size === size);
    if (existing) existing.quantity = (existing.quantity||1) + 1;
    else cart.push({ name: currentProduct.name, price: currentProduct.price||0, image: currentProduct.img, size, quantity: 1 });
    localStorage.setItem('fab_cart', JSON.stringify(cart));
    updateCartCount();
    // small confirmation
    modalAdd.textContent = 'Ajouté ✓';
    setTimeout(()=> modalAdd.textContent = 'Ajouter au panier', 900);
  });

  // init: show all
  applyFilter('all');

  // nice initial reveal
  const reveal = () => {
    const visible = document.querySelectorAll('.products .card:not(.hide)');
    visible.forEach((c,i) => {
      c.style.opacity = 0;
      c.style.transform = 'translateY(14px)';
      setTimeout(()=> { c.style.opacity = 1; c.style.transform = 'translateY(0)'; }, 50 * i);
    });
  };
  setTimeout(reveal,120);

  // keyboard ESC to close modal
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('show')) closeModal();
  });
});
