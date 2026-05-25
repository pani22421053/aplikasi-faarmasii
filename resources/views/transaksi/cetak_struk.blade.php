success: function(response) {
    alert("Simpan Berhasil!");
    // Buka halaman struk di tab baru
    var cetakWindow = window.open("/transaksi/cetak/" + response.transaksi_id, '_blank');
    // Langsung panggil perintah cetak otomatis saat tab terbuka
    cetakWindow.onload = function() {
        cetakWindow.print();
    };
    location.reload();
}