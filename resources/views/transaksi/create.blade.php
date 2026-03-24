@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="main-card" style="background: white; border-radius: 20px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); margin-bottom: 30px;">
        <h2 style="font-weight: bold; margin-bottom: 20px; color: #333;">Halaman Transaksi Penjualan</h2>
        
        <div class="row">
            <div class="col-md-4" style="margin-bottom: 15px;">
                <label style="font-weight: 600;">1. Kategori Pembeli:</label>
                <select id="kategori_pembeli" class="form-control" style="border-radius: 10px;">
                    <option value="umum">Umum (Harga Normal)</option>
                    <option value="bidan">Bidan (Diskon 5%)</option>
                    <option value="reseller">Reseller (Diskon 10%)</option>
                </select>
            </div>

            <div class="col-md-4" style="margin-bottom: 15px;">
                <label style="font-weight: 600;">2. Pilih Nama Obat:</label>
                <select id="pilih_obat" class="form-control" style="border-radius: 10px;">
                    <option value="">-- Pilih Obat --</option>
                    @if(isset($data_obat))
                        @foreach($data_obat as $obat)
                            <option value="{{ $obat->id }}" data-harga="{{ $obat->harga }}">
                                {{ $obat->nama_obat }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div class="col-md-4" style="margin-bottom: 15px;">
                <label style="font-weight: 600;">3. Jumlah Beli:</label>
                <input type="number" id="jumlah_beli" class="form-control" value="1" min="1" style="border-radius: 10px;">
            </div>
        </div>

        <div class="row" style="margin-top: 10px;">
            <div class="col-md-12">
                <label style="font-weight: 600;">Harga Satuan (Setelah Diskon):</label>
                <input type="text" id="harga_tampil" class="form-control" readonly 
                       style="background: #f8f9fa; font-weight: bold; color: #007ead; border-radius: 10px;" 
                       placeholder="Harga muncul otomatis...">
            </div>
        </div>

        <button type="button" id="btn_tambah" class="btn btn-primary" style="border-radius: 10px; margin-top: 20px; width: 100%; font-weight: bold; padding: 10px;">
            <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
        </button>
    </div>

    <div class="main-card" style="background: white; border-radius: 20px; padding: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <h4 style="font-weight: bold; margin-bottom: 20px; color: #333;">Daftar Belanja</h4>
        <div class="table-responsive">
            <table class="table table-hover" id="tabel_keranjang">
                <thead style="background: #007ead; color: white;">
                    <tr>
                        <th>Nama Obat</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr id="baris_kosong">
                        <td colspan="5" class="text-center" style="color: #999; padding: 30px;">Belum ada obat yang dimasukkan ke keranjang.</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr style="background: #f1f1f1; font-weight: bold; font-size: 1.2rem;">
                        <td colspan="3" class="text-right">TOTAL BAYAR:</td>
                        <td id="total_bayar" style="color: #d9534f;">Rp 0</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <button type="button" id="btn_simpan" class="btn btn-success" style="width: 100%; border-radius: 10px; font-weight: bold; margin-top: 15px; padding: 12px;">
            SIMPAN TRANSAKSI & CETAK STRUK
        </button>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        
        // Fungsi Hitung Harga
        function hitungHargaSatuan() {
            var hargaAsli = $('#pilih_obat option:selected').data('harga');
            var kategori = $('#kategori_pembeli').val();
            var hargaFinal = hargaAsli;

            if (hargaAsli) {
                if (kategori === 'bidan') hargaFinal = hargaAsli * 0.95;
                else if (kategori === 'reseller') hargaFinal = hargaAsli * 0.90;

                $('#harga_tampil').val('Rp ' + Math.round(hargaFinal).toLocaleString('id-ID'));
            } else {
                $('#harga_tampil').val('');
            }
        }

        $('#pilih_obat, #kategori_pembeli').on('change', function() {
            hitungHargaSatuan();
        });

        // Fungsi Tambah ke Keranjang
        $('#btn_tambah').on('click', function() {
            var idObat = $('#pilih_obat').val();
            var namaObat = $('#pilih_obat option:selected').text();
            var hargaTampil = $('#harga_tampil').val();
            var jumlah = $('#jumlah_beli').val();
            
            if (!hargaTampil || idObat == "") {
                alert("Pilih obat dulu ya, Pani!");
                return;
            }

            var hargaAngka = parseInt(hargaTampil.replace(/[^0-9]/g, ''));
            var subtotal = hargaAngka * jumlah;

            $('#baris_kosong').remove();

            var barisBaru = `
                <tr>
                    <td class="font-weight-bold">${namaObat}</td>
                    <td>${hargaTampil}</td>
                    <td>${jumlah}</td>
                    <td class="subtotal_angka" data-value="${subtotal}" data-obat-id="${idObat}">Rp ${subtotal.toLocaleString('id-ID')}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-danger btn-sm btn_hapus" style="border-radius: 5px;">Hapus</button>
                    </td>
                </tr>
            `;
            
            $('#tabel_keranjang tbody').append(barisBaru);
            updateTotalBayar();
        });

        // Fungsi Hapus Baris
        $(document).on('click', '.btn_hapus', function() {
            $(this).closest('tr').remove();
            if ($('#tabel_keranjang tbody tr').length === 0) {
                $('#tabel_keranjang tbody').append('<tr id="baris_kosong"><td colspan="5" class="text-center" style="color: #999; padding: 30px;">Belum ada obat yang dimasukkan ke keranjang.</td></tr>');
            }
            updateTotalBayar();
        });

        // Fungsi Update Total
        function updateTotalBayar() {
            var total = 0;
            $('.subtotal_angka').each(function() {
                total += parseInt($(this).data('value'));
            });
            $('#total_bayar').text('Rp ' + total.toLocaleString('id-ID'));
        }

        // Fungsi Simpan (AJAX)
        $('#btn_simpan').on('click', function() {
            var items = [];
            var totalBayar = parseInt($('#total_bayar').text().replace(/[^0-9]/g, ''));
            var kategori = $('#kategori_pembeli').val();

            $('#tabel_keranjang tbody tr').each(function() {
                if ($(this).attr('id') !== 'baris_kosong') {
                    var row = $(this);
                    items.push({
                        obat_id: row.find('.subtotal_angka').data('obat-id'), 
                        jumlah: row.find('td:eq(2)').text(),
                        harga_satuan: parseInt(row.find('td:eq(1)').text().replace(/[^0-9]/g, '')),
                        subtotal: row.find('.subtotal_angka').data('value')
                    });
                }
            });

            if (items.length === 0) {
                alert("Keranjang masih kosong, Pani!");
                return;
            }

            $.ajax({
                url: "{{ route('transaksi.store') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    kategori_pembeli: kategori,
                    total_bayar: totalBayar,
                    items: items
                },
                success: function(response) {
                    alert(response.message);
                    location.reload(); 
                },
                error: function(xhr) {
                    alert("Gagal simpan: " + xhr.responseJSON.message);
                }
            });
        });
    });
</script>
@endsection