// Fungsi untuk menangani pengiriman form
document.getElementById("workshop-form").addEventListener("submit", function(event) {
    event.preventDefault();  // Mencegah form untuk dikirim ke server

    // Ambil nilai dari form
    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const phone = document.getElementById("phone").value;
    const workshop = document.getElementById("workshop").value;
    const date = document.getElementById("date").value;
    const address = document.getElementById("address").value;

    // Membuat ringkasan pendaftaran
    const registrationSummary = `
        <li><strong>Nama Lengkap:</strong> ${name}</li>
        <li><strong>Email:</strong> ${email}</li>
        <li><strong>No. Telepon:</strong> ${phone}</li>
        <li><strong>Kelas Workshop:</strong> ${workshop}</li>
        <li><strong>Tanggal Kelas:</strong> ${date}</li>
        <li><strong>Alamat:</strong> ${address}</li>
    `;

    // Tampilkan ringkasan pendaftaran di halaman
    document.getElementById("summary-list").innerHTML = registrationSummary;

    // Reset form setelah submit
    document.getElementById("workshop-form").reset();
});
