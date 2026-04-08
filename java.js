let menu = document.querySelector('#menu-icon');
let navbar = document.querySelector('.navbar');

if(menu){
    menu.onclick = () => {
        navbar.classList.toggle('active');
    }
}

window.onscroll = () => {
    navbar.classList.remove('active');
}
// ======================
// SEARCH PRODUK 🔍
// ======================
let searchInput = document.getElementById("searchInput");

if(searchInput){
    searchInput.addEventListener("keyup", function () {
        let filter = searchInput.value.toLowerCase();
        let products = document.querySelectorAll(".box");

        products.forEach(function (item) {
            let title = item.querySelector(".product-title").textContent.toLowerCase();

            if (title.includes(filter)) {
                item.style.display = "";
            } else {
                item.style.display = "none";
            }
        });
    });
}


