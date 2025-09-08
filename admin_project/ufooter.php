 <!-- Footer -->
    <footer class="footer text-center py-4" id="contact">
        <p>© 2025 VBA Collections. All Rights Reserved.</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Scroll Animation Script -->
    <script>
        const faders = document.querySelectorAll('.fade-in');
        const appearOptions = { threshold: 0.8 };
        const appearOnScroll = new IntersectionObserver(function (entries, observer) {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('appear');
                observer.unobserve(entry.target);
            });
        }, appearOptions);
        faders.forEach(fader => appearOnScroll.observe(fader));

        const cartOverlay = document.getElementById('cartOverlay');
        const closeCart = document.getElementById('closeCart');
        const cartItemsList = document.getElementById('cartItems');
        const cartTotal = document.getElementById('cartTotal');
        let cart = [];

        // Add to Cart Event
        document.querySelectorAll('.add-to-cart').forEach(btn => {
            btn.addEventListener('click', () => {
                const name = btn.getAttribute('data-name');
                const price = parseFloat(btn.getAttribute('data-price'));
                cart.push({ name, price });
                updateCart();
                cartOverlay.style.width = '100%';
            });
        });

        // Update Cart UI
        function updateCart() {
            cartItemsList.innerHTML = '';
            let total = 0;
            cart.forEach(item => {
                total += item.price;
                const li = document.createElement('li');
                li.classList.add('list-group-item', 'd-flex', 'justify-content-between');
                li.textContent = item.name;
                const priceSpan = document.createElement('span');
                priceSpan.textContent = `$${item.price}`;
                li.appendChild(priceSpan);
                cartItemsList.appendChild(li);
            });
            cartTotal.textContent = `$${total}`;
        }

        // Close Cart
        closeCart.addEventListener('click', () => {
            cartOverlay.style.width = '0';
        });
    </script>

</body>

</html>