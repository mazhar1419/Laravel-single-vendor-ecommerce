document.addEventListener('DOMContentLoaded', () => {

    function showToast(message) {
        const toast = document.getElementById("toast");
        toast.textContent = message;
        toast.className = "toast show";
        setTimeout(() => { toast.className = toast.className.replace("show", ""); }, 3000);
    }

    function getStorage(key) { return JSON.parse(localStorage.getItem(key)) || []; }
    function setStorage(key, data) { localStorage.setItem(key, JSON.stringify(data)); }

function updateHeaderBadges() {
    const cartCount = getStorage("cart").reduce((acc, item) => acc + (item.qty || 1), 0);
    const wishlistCount = getStorage("wishlist").length;

    // ===== Desktop header badges =====
    document.querySelectorAll('.btn .fa-shopping-cart + .badge').forEach(el => el.textContent = cartCount);
    document.querySelectorAll('.btn .fa-heart + .badge').forEach(el => el.textContent = wishlistCount);

    // ===== Mobile bottom nav badges =====
    document.querySelectorAll('.mobile-bottom-nav .fa-shopping-cart + .badge').forEach(el => el.textContent = cartCount);
    document.querySelectorAll('.mobile-bottom-nav .fa-heart + .badge').forEach(el => el.textContent = wishlistCount);
}

function trackEvent(eventName, eventData) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const token = localStorage.getItem('tracking_token');

    if (!token) return; // No token, skip

    fetch('/tracking/event', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({
            session_token: token,
            event_name: eventName,
            data: eventData
        })
    }).catch(err => console.error('Tracking error:', err));
}


    
    document.querySelectorAll('.out-of-Stock').forEach(el => {
    el.addEventListener('click', () => {
        showToast("Out of Stock");
    });
});


    // ===== Add product directly (no attribute) =====
    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', () => {
            const hasAttribute = btn.dataset.hasAttribute == "1"; // flag to check attribute
            const price = btn.dataset.discount && parseInt(btn.dataset.discount) > 0
                ? parseInt(btn.dataset.discount)
                : parseInt(btn.dataset.price);

            if (!hasAttribute) {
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
                
                 // ===== TRACKING =====
    trackEvent('add_to_cart', {
        product_id: btn.dataset.id,
        name: btn.dataset.name,
        price: price,
        qty: 1,
        attributes: []
    });
            }
        });
    });
    

    // ===== Attribute Modal =====
    let currentProduct = {};

    document.querySelectorAll('.select-option-btn').forEach(btn => {
        btn.addEventListener('click', () => {

            currentProduct = {
                id: btn.dataset.id,
                name: btn.dataset.name,
                price: parseInt(btn.dataset.price),
                discount: parseInt(btn.dataset.discount || 0),
                img: btn.dataset.img
            };

            document.getElementById("modalProductName").textContent = currentProduct.name;
            document.getElementById("modalProductImg").src = currentProduct.img;
            document.getElementById("modalPrice").textContent = (parseInt(currentProduct.discount) > 0
                ? parseInt(currentProduct.discount)
                : parseInt(currentProduct.price));

            fetch(`/product-attributes/${currentProduct.id}`)
                .then(res => res.json())
                .then(data => {
                    const attrContainer = document.getElementById("modalAttributes");
                    attrContainer.innerHTML = '';

                    data.attributesGrouped.forEach(group => {
                        const div = document.createElement('div');
                        div.classList.add('mb-2');

                        const label = document.createElement('label');
                        label.textContent = group.name;
                        div.appendChild(label);

                        const select = document.createElement('select');
                        select.classList.add('form-control', 'modal-attribute-select');
                        select.dataset.group = group.name;
                        select.innerHTML = `<option value="">Select ${group.name}</option>`;

                        group.options.forEach(opt => {
                            const optionEl = document.createElement('option');
                            optionEl.value = opt.id;
                            optionEl.dataset.price = parseInt(opt.discount_price) > 0 ? parseInt(opt.discount_price) : (parseInt(opt.price) > 0 ? parseInt(opt.price) : 0);
                            optionEl.dataset.name = opt.option_name;
                            optionEl.textContent = opt.option_name; // show only name
                            select.appendChild(optionEl);
                        });

                        div.appendChild(select);
                        attrContainer.appendChild(div);
                    });

                    $('#attributeModal').modal('show');

                    const addBtn = document.getElementById('addToCartWithAttr');
                    const buyBtn = document.getElementById('buyNowWithAttr');
                    const selects = document.querySelectorAll('.modal-attribute-select');

                    function updateModalPrice() {
                        let allSelected = true;
                        let finalPrice = parseInt(currentProduct.discount) > 0 ? parseInt(currentProduct.discount) : parseInt(currentProduct.price);

                        selects.forEach(s => {
                            const opt = s.options[s.selectedIndex];
                            if (!opt.value) allSelected = false;
                            else {
                                const p = parseInt(opt.dataset.price);
                                if (p > 0) finalPrice = p; // override only if > 0
                            }
                        });

                        document.getElementById("modalPrice").textContent = finalPrice;
                        addBtn.disabled = !allSelected;
                        buyBtn.disabled = !allSelected;
                    }

                    selects.forEach(s => s.addEventListener('change', updateModalPrice));

                    // Add to cart
                    addBtn.onclick = function() {
                        const finalPrice = parseInt(document.getElementById("modalPrice").textContent);
                        const selectedAttributes = [];
                        selects.forEach(s => selectedAttributes.push({
                            name: s.dataset.group,
                            option: s.options[s.selectedIndex].dataset.name,
                            id: s.value
                        }));

                        let cart = getStorage("cart");

                        const existingIndex = cart.findIndex(item => 
                            item.id == currentProduct.id &&
                            JSON.stringify(item.attributes) === JSON.stringify(selectedAttributes)
                        );

                        if (existingIndex > -1) {
                            cart[existingIndex].qty = (cart[existingIndex].qty || 1) + 1;
                        } else {
                            cart.push({
                                id: currentProduct.id,
                                name: currentProduct.name,
                                price: finalPrice,
                                qty: 1,
                                img: currentProduct.img,
                                attributes: selectedAttributes
                            });
                        }

                        setStorage("cart", cart);
                        $('#attributeModal').modal('hide');
                        showToast("Added to Cart");
                        updateHeaderBadges();
                        
                          // ===== TRACKING =====
    trackEvent('add_to_cart', {
        product_id: currentProduct.id,
        name: currentProduct.name,
        price: finalPrice,
        qty: 1,
        attributes: selectedAttributes
    });
                    };
                    // Add to cart
                    buyBtn.onclick = function() {
                        const finalPrice = parseInt(document.getElementById("modalPrice").textContent);
                        const selectedAttributes = [];
                        selects.forEach(s => selectedAttributes.push({
                            name: s.dataset.group,
                            option: s.options[s.selectedIndex].dataset.name,
                            id: s.value
                        }));

                        let cart = getStorage("cart");

                        const existingIndex = cart.findIndex(item => 
                            item.id == currentProduct.id &&
                            JSON.stringify(item.attributes) === JSON.stringify(selectedAttributes)
                        );

                        if (existingIndex > -1) {
                            cart[existingIndex].qty = (cart[existingIndex].qty || 1) + 1;
                        } else {
                            cart.push({
                                id: currentProduct.id,
                                name: currentProduct.name,
                                price: finalPrice,
                                qty: 1,
                                img: currentProduct.img,
                                attributes: selectedAttributes
                            });
                        }

                        setStorage("cart", cart);
                       window.location.href = '/checkoutNow';
                        
                    };
                });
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

            // Redirect to checkout page
            window.location.href = '/checkoutNow';  // Replace with your checkout URL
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

        // Get wishlist from localStorage
        let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];

        // Check if already in wishlist
        if (wishlist.find(w => w.id == productId)) {
            showToast("Already in Wishlist");
            updateHeaderBadges();
            return;
        }

        // CSRF token from meta tag
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // POST to server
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
            if(!data) return;

            if(data.success){
                // Add to localStorage only on success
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
            }
            else {
            window.location.href = '/login';
        }
        })
        .catch(err => console.error(err));
    });

});

 $('#attributeModal').on('hidden.bs.modal', function () {
        const addBtn = document.getElementById('addToCartWithAttr');
        const buyBtn = document.getElementById('buyNowWithAttr');
        addBtn.disabled = true;
        buyBtn.disabled = true;
    });
    updateHeaderBadges();
});
