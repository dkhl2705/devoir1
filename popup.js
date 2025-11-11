
const modal = document.getElementById("productModal");
const modalImg = document.getElementById("modalImg");
const modalTitle = document.getElementById("modalTitle");
const modalPrice = document.getElementById("modalPrice");
const closeBtn = document.querySelector(".close");

// Quand on clique sur "Voir"
document.querySelectorAll(".btn-outline").forEach(link => {
  link.addEventListener("click", e => {
    e.preventDefault();
    const card = link.closest(".product-card");
    const img = card.querySelector("img").src;
    const title = card.querySelector(".product-title").textContent;
    const price = card.querySelector(".product-price strong").textContent;

    modalImg.src = img;
    modalTitle.textContent = title;
    modalPrice.textContent = "Prix : " + price;

    modal.style.display = "flex";
    document.body.style.overflow = "hidden";
  });
});

// Fermer le popup
closeBtn.onclick = () => {
  modal.style.display = "none";
  document.body.style.overflow = "auto";
};

window.onclick = e => {
  if (e.target === modal) {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
  }
};

// Ajouter au panier => rediriger vers panier.php
document.getElementById("addToCartBtn").addEventListener("click", () => {
  const title = modalTitle.textContent;
  const price = modalPrice.textContent.replace("Prix : ", "");
  const size = document.getElementById("sizeSelect").value;

  // Redirection vers panier.php avec paramètres
  const url = `panier.php?nom=${encodeURIComponent(title)}&prix=${encodeURIComponent(price)}&taille=${encodeURIComponent(size)}`;
  window.location.href = url;
});
