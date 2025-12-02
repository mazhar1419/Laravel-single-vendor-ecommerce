document.addEventListener("DOMContentLoaded", function () {
    // Sticky header
    const header = document.querySelector(".sticky-header");
    window.addEventListener("scroll", function () {
        if (window.scrollY > 10) {
            header.classList.add("sticky-active");
        } else {
            header.classList.remove("sticky-active");
        }
    });

    // Typewriter effect for search placeholder
    const searchBox = document.getElementById("search-box");
   const suggestions = window.categories || [];

    let suggestionIndex = 0;
    let charIndex = 0;
    let typing = true;

    function typeWriter() {
        let currentText = suggestions[suggestionIndex];

        if (typing) {
            searchBox.setAttribute("placeholder", currentText.substring(0, charIndex++));
            if (charIndex > currentText.length) {
                typing = false;
                setTimeout(typeWriter, 1500); // Pause before deleting
                return;
            }
        } else {
            searchBox.setAttribute("placeholder", currentText.substring(0, charIndex--));
            if (charIndex === 0) {
                typing = true;
                suggestionIndex = (suggestionIndex + 1) % suggestions.length;
            }
        }
        setTimeout(typeWriter, typing ? 100 : 50);
    }

    typeWriter();
    
    
    
    if (window.location.pathname !== "/" && window.location.pathname !== "/index.html") {
        const categoryMenu = document.getElementById("navbar-vertical");
       
    }
});

