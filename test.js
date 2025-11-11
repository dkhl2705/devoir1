let cart = JSON.parse(localStorage.getItem('cart')) || [];

document.querySelectorAll('.buy-link').forEach(button => {
  button.addEventListener('click', (e) => {
    e.preventDefault();
    const productCard = e.target.closest('.product-card');
    const product = {
      name: productCard.querySelector('.para2').textContent,
      price: parseInt(productCard.querySelector('.current-price').textContent.replace(/\D/g, '')),
      image: productCard.querySelector('img').src,
      quantity: 1
    };
    addToCart(product);
  });
});

function addToCart(product) {
  const existingItem = cart.find(item => item.name === product.name);
  if (existingItem) {
    existingItem.quantity++;
  } else {
    cart.push(product);
  }
  updateCartDisplay();
  saveCart();
}

function updateCartDisplay() {
  const cartItems = document.querySelector('.cart-items');
  const cartTotal = document.querySelector('.cart-total');
  const cartCount = document.querySelector('.cart-count');
  
  cartItems.innerHTML = '';
  let total = 0;

  cart.forEach((item, index) => {
    total += item.price * item.quantity;
    cartItems.innerHTML += `
      <div class="cart-item">
        <img src="${item.image}" width="50" height="50">
        <div>
          <p>${item.name}</p>
          <p>${item.quantity} x ${item.price.toLocaleString()} FCFA</p>
        </div>
        <span class="remove-item" data-index="${index}">✕</span>
      </div>
    `;
  });

  cartTotal.textContent = `Total : ${total.toLocaleString()} FCFA`;
  cartCount.textContent = cart.reduce((acc, item) => acc + item.quantity, 0);
}

// Gestion des événements
document.getElementById('cartIcon').addEventListener('click', () => {
  document.getElementById('cartModal').style.display = 'block';
});

document.querySelector('.cart-items').addEventListener('click', (e) => {
  if (e.target.classList.contains('remove-item')) {
    const index = e.target.dataset.index;
    cart.splice(index, 1);
    updateCartDisplay();
    saveCart();
  }
});

function saveCart() {
  localStorage.setItem('cart', JSON.stringify(cart));
}

// Initialiser le panier au chargement
updateCartDisplay();