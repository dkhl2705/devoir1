document.addEventListener('DOMContentLoaded', () => {
    const addButtons = document.querySelectorAll('.btn-primary');
    const cartCount = document.querySelector('.cart-count');

    addButtons.forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();

            const productCard = btn.closest('.product-card');
            const productId = productCard.dataset.id;
            const taille = 'M'; // ou récupérer depuis la popup si ouverte

            // Appel AJAX
            const response = await fetch('add_to_cart.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `product_id=${productId}&taille=${taille}`
            });
            const result = await response.json();

            if(result.success){
                cartCount.textContent = result.count;

                // Popup succès
                const popup = document.createElement('div');
                popup.classList.add('cart-popup');
                popup.textContent = result.message;
                document.body.appendChild(popup);

                popup.style.animation = 'slideUp 1s ease forwards';
                setTimeout(()=> popup.remove(), 2000);
            } else {
                alert(result.message);
            }
        });
    });
});
