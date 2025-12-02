@extends('layouts.app')
@section('title', 'Wishlist - '.($website->name ?? 'Bazaar'))
@section('content')

<style>
.wishlist-container {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.wishlist-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background-color: #fff;
    transition: box-shadow 0.2s;
}
.wishlist-item:hover {
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
.wishlist-item img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
}
.wishlist-item-details {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.wishlist-item-title {
    font-weight: 600;
    font-size: 16px;
    margin-bottom: 5px;
    color: #333;
    text-decoration: none;
}
.wishlist-item-title:hover {
    text-decoration: underline;
}
.wishlist-item-price {
    color: #007bff;
    font-weight: 600;
    font-size: 15px;
}
.btn-remove {
    background: #84027E;
    color: #fff;
    border: none;
    padding: 8px 12px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    transition: background 0.2s;
}
.btn-remove:hover {
    background: #c82333;
}
.empty-message {
    text-align: center;
    font-size: 18px;
    color: #777;
    margin-top: 30px;
}
</style>

<div class="container pt-5">
    <h2 class="mb-4">Your Wishlist</h2>
    <div id="wishlistContainer" class="wishlist-container"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const wishlistContainer = document.getElementById('wishlistContainer');

    function getStorage(key) { return JSON.parse(localStorage.getItem(key)) || []; }
    function setStorage(key, data) { localStorage.setItem(key, JSON.stringify(data)); }
    function showToast(message) {
        const toast = document.getElementById("toast");
        toast.textContent = message;
        toast.className = "toast show";
        setTimeout(() => { toast.className = toast.className.replace("show", ""); }, 3000);
    }
    function updateHeaderBadges() {
        const wishlistCount = getStorage("wishlist").length;
        document.querySelectorAll('.btn .fa-heart + .badge').forEach(el => el.textContent = wishlistCount);
    }

    function renderWishlist() {
        let wishlist = getStorage('wishlist');
        wishlistContainer.innerHTML = '';

        if (wishlist.length === 0) {
            wishlistContainer.innerHTML = '<div class="empty-message">Your wishlist is empty.</div>';
            return;
        }

        wishlist.forEach(item => {
            const div = document.createElement('div');
            div.className = 'wishlist-item';

            div.innerHTML = `
                <img src="${item.img}" alt="${item.name}">
                <div class="wishlist-item-details">
                    <a href="/product/${item.id}" class="wishlist-item-title">${item.name}</a>
                    <div class="wishlist-item-price">৳${item.price}</div>
                </div>
                <button class="btn-remove">Remove</button>
            `;

            // Remove button
            div.querySelector('.btn-remove').addEventListener('click', () => {
                wishlist = wishlist.filter(w => w.id != item.id);
                setStorage('wishlist', wishlist);
                showToast('Removed from Wishlist');
                renderWishlist();
                updateHeaderBadges();
            });

            wishlistContainer.appendChild(div);
        });
    }

    renderWishlist();
    updateHeaderBadges();
});
</script>

@endsection
