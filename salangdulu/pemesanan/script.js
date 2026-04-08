// Harga produk
const productPrices = {
    produk1: 46,
    produk2: 47.8,
    produk3: 42,
    produk4: 15,
    produk5:8
};

// Fungsi untuk menghitung total harga
function calculateTotalPrice() {
    const product = document.getElementById("product").value;
    const quantity = document.getElementById("quantity").value;
    
    const price = productPrices[product];
    const totalPrice = price * quantity;
    
    document.getElementById("total-price").value = "$ " + totalPrice.toLocaleString();
}

// Menghitung harga setiap kali produk atau jumlah berubah
document.getElementById("product").addEventListener("change", calculateTotalPrice);
document.getElementById("quantity").addEventListener("input", calculateTotalPrice);

// Menangani pengiriman form
document.getElementById("order-form").addEventListener("submit", function(event) {
    event.preventDefault();

    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const phone = document.getElementById("phone").value;
    const product = document.getElementById("product").value;
    const quantity = document.getElementById("quantity").value;
    const address = document.getElementById("address").value;
    const totalPrice = document.getElementById("total-price").value;

    const orderSummary = `
        <li><strong>Nama:</strong> ${name}</li>
        <li><strong>Email:</strong> ${email}</li>
        <li><strong>No. Telepon:</strong> ${phone}</li>
        <li><strong>Produk:</strong> ${product}</li>
        <li><strong>Jumlah:</strong> ${quantity}</li>
        <li><strong>Alamat:</strong> ${address}</li>
        <li><strong>Total Harga:</strong> ${totalPrice}</li>
    `;

    document.getElementById("summary-list").innerHTML = orderSummary;

    // Reset the form
    document.getElementById("order-form").reset();
    document.getElementById("total-price").value = "";
});

