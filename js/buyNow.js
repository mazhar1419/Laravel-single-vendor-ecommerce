document.addEventListener('DOMContentLoaded', () => {

    // Show toast function
    function showToast(message) {
        const toast = document.getElementById("toast");
        toast.textContent = message;
        toast.className = "toast show";
        setTimeout(() => { toast.className = toast.className.replace("show", ""); }, 3000);
    }

    // Get and Set LocalStorage functions
    function getStorage(key) { return JSON.parse(localStorage.getItem(key)) || []; }
    function setStorage(key, data) { localStorage.setItem(key, JSON.stringify(data)); }

    function updateHeaderBadges() {
        const cartCount = getStorage("cart").reduce((acc, item) => acc + (item.qty || 1), 0);
        const wishlistCount = getStorage("wishlist").length;

        document.querySelectorAll('.btn .fa-shopping-cart + .badge').forEach(el => el.textContent = cartCount);
        document.querySelectorAll('.btn .fa-heart + .badge').forEach(el => el.textContent = wishlistCount);
    }

    // ===== Add product directly (no attribute) to Cart =====
    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', () => {
            const price = btn.dataset.discount && parseInt(btn.dataset.discount) > 0
                ? parseInt(btn.dataset.discount)
                : parseInt(btn.dataset.price);

            let cart = getStorage("cart");
            const existingIndex = cart.findIndex(item => item.id == btn.dataset.id && (!item.attributes || item.attributes.length == 0));

            if (existingIndex > -1) {
                cart[existingIndex].qty = (cart[existingIndex].qty || 1) + 1;
            } else {
                cart.push({
                    id: btn.dataset.id,
                    name: btn.dataset.name,
                    price: price,
                    qty: 1,
                    img: btn.dataset.img,
                    attributes: []
                });
            }

            setStorage("cart", cart);
            showToast("Added to Cart");
            updateHeaderBadges();
        });
    });

    // ===== Buy Now Button Logic =====
    document.querySelectorAll('.buy-now').forEach(btn => {
        btn.addEventListener('click', () => {
            const price = btn.dataset.discount && parseInt(btn.dataset.discount) > 0
                ? parseInt(btn.dataset.discount)
                : parseInt(btn.dataset.price);

            let cart = getStorage("cart");
            const existingIndex = cart.findIndex(item => item.id == btn.dataset.id && (!item.attributes || item.attributes.length == 0));

            // Add the product to the cart or increase quantity if it exists
            if (existingIndex > -1) {
                cart[existingIndex].qty = (cart[existingIndex].qty || 1) + 1;
            } else {
                cart.push({
                    id: btn.dataset.id,
                    name: btn.dataset.name,
                    price: price,
                    qty: 1,
                    img: btn.dataset.img,
                    attributes: []
                });
            }

            // Store updated cart
            setStorage("cart", cart);
            showToast("Added to Cart");

            // Redirect to checkout page
            window.location.href = '/checkout';  // Replace with your checkout URL
        });
    });

    // ===== Wishlist =====
    document.querySelectorAll('.wishlist-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const price = btn.dataset.discount && parseInt(btn.dataset.discount) > 0
                ? parseInt(btn.dataset.discount)
                : parseInt(btn.dataset.price);
            const productId = btn.dataset.id;
            const productName = btn.dataset.name;
            const img = btn.dataset.img;

            let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];

            if (wishlist.find(w => w.id == productId)) {
                showToast("Already in Wishlist");
                updateHeaderBadges();
                return;
            }

            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch('/wishlist', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ product_id: productId })
            })
            .then(res => res.json())
            .then(data => {
                if (!data) return;

                if (data.success) {
                    wishlist.push({
                        id: productId,
                        name: productName,
                        price: price,
                        img: img,
                        qty: 1
                    });
                    localStorage.setItem('wishlist', JSON.stringify(wishlist));
                    showToast(data.message || 'Added to Wishlist');
                    updateHeaderBadges();
                } else {
                    window.location.href = '/login';
                }
            })
            .catch(err => console.error(err));
        });
    });

    updateHeaderBadges();
});
