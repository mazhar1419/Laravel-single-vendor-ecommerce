
document.addEventListener('DOMContentLoaded', () => {
    const searchBox = document.getElementById('search-box');

    // Listen for Enter key
    searchBox.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const query = this.value.trim();
            if(query) {
                window.location.href = `/product?product_name=${encodeURIComponent(query)}`;
            }
        }
    });

    // Optional: if you have a search button
    const searchBtn = document.querySelector('.input-group-text');
    if(searchBtn) {
        searchBtn.addEventListener('click', function() {
            const query = searchBox.value.trim();
            if(query) {
                window.location.href = `/product?product_name=${encodeURIComponent(query)}`;
            }
        });
    }
});
