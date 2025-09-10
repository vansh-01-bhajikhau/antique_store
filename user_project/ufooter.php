 <!-- Footer -->
 <footer class="footer bg-black text-[#f2e8d5] py-10 px-6" id="about_us">
     <div class="container mx-auto text-center space-y-6 py-4">
         <div class="row justify-content-center align-items-center">
             <div class="col-4">
                 <img src="./client_pics/logo/bhai.png" alt="VBA Collections Logo" class="footer_img" style="width:400px;">
             </div>

             <div class="col-4">
                 <h5 class="mb-3 text-white">Opening Hours</h5>
                 <p>Mon – Fri: 10:00 AM – 7:00 PM</p>
                 <p>Saturday: 11:00 AM – 5:00 PM</p>
                 <p>Sunday: Closed</p>
             </div>

             <div class="col-4" style="margin-top: 30px;">
                 <h2 class="text-2xl font-serif tracking-wide text-white">VBA Collections</h2>
                 <p class="text-sm italic">Timeless antiques & vintage treasures</p>

                 <div class="flex justify-center gap-6 text-sm">
                     <a href="About_us.php" class="text-white no-underline hover:text-[#c9a23f] transition">About Us</a>
                     <a href="uproduct.php" class="text-white no-underline hover:text-[#c9a23f] transition">Shop</a>
                     <a href="ucategory.php" class="text-white no-underline hover:text-[#c9a23f] transition">Gallery</a>
                     <a href="contact_us.php" class="text-white no-underline hover:text-[#c9a23f] transition">Contact</a>
                 </div>

                
                 <div class="w-24 mx-auto border-b border-[#c9a23f]"></div>

                
                 <div class="space-y-1 text-sm">
                     <p>Email: <a href="mailto:vbacollection@gmail.com" class="text-white no-underline hover:text-[#c9a23f]">vbacollection@gmail.com</a></p>
                     <p>Phone: +91 98765 43210</p>
                     <p>Location: Shree Uttar Gujrat Collage, India</p>
                 </div>

                
                 <div class="flex justify-center gap-4 text-xl">
                     <a href="#" class="text-white no-underline hover:text-[#c9a23f]"><i class="fab fa-facebook"></i></a>
                     <a href="#" class="text-white no-underline hover:text-[#c9a23f]"><i class="fab fa-instagram"></i></a>
                     <a href="#" class="text-white no-underline hover:text-[#c9a23f]"><i class="fab fa-twitter"></i></a>
                 </div>
             </div>
         </div>

         
         <p class="text-xs text-[#d6c6a5] mt-6">© 2025 VBA Collections. All Rights Reserved.</p>
     </div>
 </footer>

 <!-- FontAwesome for icons -->
 <script src="https://kit.fontawesome.com/yourkey.js" crossorigin="anonymous"></script>


 <!-- Bootstrap JS -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

 <!-- Scroll Animation Script -->
 <script>
     const faders = document.querySelectorAll('.fade-in');
     const appearOptions = {
         threshold: 0.5
     };
     const appearOnScroll = new IntersectionObserver(function(entries, observer) {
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
             cart.push({
                 name,
                 price
             });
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