document.addEventListener('DOMContentLoaded', () => {
    const searchBox = document.getElementById('search-box');
    const resultsContainer = document.getElementById('searchResults');
    let timeout = null;

    searchBox.addEventListener('input', function() {
        const query = this.value.trim();

        if (timeout) clearTimeout(timeout);

        if (query.length < 2) {
            resultsContainer.style.display = 'none';
            resultsContainer.innerHTML = '';
            return;
        }

        timeout = setTimeout(() => {
            fetch(`/search-products?query=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(data => {
                    let html = '';

                    if (!data.length) {
                        html = `
                            <div class="p-2 text-muted">No products found</div>
                            <a href="/product?product_name=${encodeURIComponent(query)}" class="d-block p-2 border-bottom text-decoration-none text-dark">
                                See More
                            </a>
                        `;
                    } else {
                        const displayProducts = data.slice(0, 5); // Show only first 5
                        html = displayProducts.map(p => `
                            <a href="/product?product_name=${encodeURIComponent(p.name)}" class="d-block p-2 border-bottom text-decoration-none text-dark">
                                <div class="d-flex align-items-center">
                                    <img src="/${p.img}" alt="${p.name}" style="width:40px; height:40px; object-fit:cover; margin-right:10px;">
                                    <div>
                                        <div>${p.name}</div>
                                        <small class="text-primary">৳${p.price}</small>
                                    </div>
                                </div>
                            </a>
                        `).join('');

                        // Add "See More" if more than 5 results
                        if (data.length > 5) {
                            html += `
                                <a href="/product?product_name=${encodeURIComponent(query)}" class="d-block p-2 border-bottom text-decoration-none text-dark">
                                    See More
                                </a>
                            `;
                        }
                    }

                    resultsContainer.innerHTML = html;
                    resultsContainer.style.display = 'block';
                })
                .catch(err => console.error(err));
        }, 300);
    });

    document.addEventListener('click', function(e) {
        if (!searchBox.contains(e.target) && !resultsContainer.contains(e.target)) {
            resultsContainer.style.display = 'none';
        }
    });
});
