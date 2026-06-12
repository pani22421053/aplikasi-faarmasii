@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    /* CSS TAMPILAN LEBAR & MODERN */
    #sidebar-wrapper, .sidebar { display: none !important; }
    #page-content-wrapper { width: 100% !important; padding: 0 !important; }

    :root {
        --primary-color: #0077b6;
        --secondary-color: #caf0f8;
        --accent-color: #fb8500;
        --bg-main: #e0f2fe;
    }

    body { background-color: var(--bg-main); font-family: 'Poppins', sans-serif; }
    .full-container { max-width: 95%; margin: 20px auto; }
    .glass-card { background: white; border-radius: 25px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1); padding: 30px; border: none; }
    
    .barcode-header {
        background: linear-gradient(135deg, #023e8a 0%, #0077b6 100%);
        color: white; border-radius: 25px; padding: 40px; margin-bottom: 30px; text-align: center;
    }

    .barcode-input {
        background: white; color: #023e8a; font-size: 2.2rem; font-weight: bold;
        height: 80px; border-radius: 15px; border: 4px solid var(--secondary-color); text-align: center; margin-top: 15px;
    }

    /* KOTAK PENCARIAN SELECT2 */
    .select2-container .select2-selection--single {
        height: 55px !important; border-radius: 12px !important; border: 2px solid #ddd !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 50px !important; padding-left: 15px !important; font-size: 1.1rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 50px !important; }

    .form-control-lg-custom { height: 55px; font-size: 1.1rem; border-radius: 12px; border: 2px solid #ddd; }
    .total-box { background: #1e293b; color: white; border-radius: 20px; padding: 25px; display: flex; justify-content: space-between; align-items: center; }
    .big-price { font-size: 2.8rem; font-weight: 800; color: #38bdf8; }
    .btn-selesaikan { background: #facc15; color: #1e293b; font-size: 1.4rem; font-weight: bold; padding: 15px 40px; border-radius: 15px; border: none; transition: 0.3s; }

    /* CSS KHUSUS PRINT */
    @media print {
        body *, .full-container, .sidebar, .wrapper { display: none !important; }
        #area-print-struk, #area-print-struk * { display: block !important; }
        #area-print-struk { position: absolute; left: 0; top: 0; width: 100%; }
    }
</style>

<div id="area-print-struk" style="display: none;"></div>

<div class="full-container">
    <div class="mb-3">
        <a href="{{ route('dashboard') }}" class="btn btn-light shadow-sm text-muted"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
    </div>

    <div class="barcode-header">
        <h1 class="fw-bold">Kasir Apotek Tanjung Sari Farma</h1>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <input type="text" id="input_barcode" class="form-control barcode-input" placeholder="SCAN DISINI" autofocus>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-4 col-lg-5">
            <div class="glass-card h-100">
                <h4 class="mb-4 border-bottom pb-2"><i class="fas fa-tag"></i> Detail Produk</h4>
                
                <div class="mb-3">
                    <label class="fw-bold small">Kategori Pembeli</label>
                    <select id="kategori_pembeli" class="form-control form-control-lg-custom">
                        <option value="umum">Umum (Standard)</option>
                        
                        @if(auth()->user()->username === 'pemilik')
                            <option value="bidan">Bidan (Harga Khusus)</option>
                            <option value="reseller">Reseller (Retail)</option>
                        @endif
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold small">Pilih/Ketik Nama Obat</label>
                    <select id="pilih_obat" class="form-control">
                        <option value="">-- Ketik Nama Obat --</option>
                        @foreach($data_obat as $obat)
                            <option value="{{ $obat->id }}" 
                                    data-harga="{{ $obat->harga }}" 
                                    data-harga-bidan="{{ $obat->harga_bidan }}" 
                                    data-harga-retail="{{ $obat->harga_retail }}">
                                {{ $obat->nama_obat }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="fw-bold small">Jumlah Beli</label>
                    <input type="number" id="jumlah_beli" class="form-control form-control-lg-custom" value="1" min="1">
                </div>

                <div class="mb-3">
                    <label class="fw-bold small">Harga Satuan</label>
                    <input type="text" id="harga_tampil" class="form-control form-control-lg-custom fw-bold text-primary" readonly placeholder="Rp 0">
                </div>

                <div class="mb-3">
                    <label class="fw-bold small text-danger"><i class="fas fa-exclamation-triangle"></i> Tgl Kadaluarsa (Rekomendasi FEFO)</label>
                    <input type="text" id="input_fefo_expired" class="form-control form-control-lg-custom fw-bold text-danger" style="background-color: #fff5f5;" readonly placeholder="-">
                </div>

                <div class="mb-3">
                    <label class="fw-bold small text-dark"><i class="fas fa-hourglass-half"></i> Sisa Hari</label>
                    <input type="text" id="input_fefo_sisa_hari" class="form-control form-control-lg-custom fw-bold text-dark" style="background-color: #f8fafc;" readonly placeholder="- Hari">
                </div>

                <div class="mb-4">
                    <label class="fw-bold small text-warning"><i class="fas fa-brain"></i> Klaster Algoritma K-Means</label>
                    <input type="text" id="input_fefo_cluster" class="form-control form-control-lg-custom fw-bold text-white" style="background-color: #64748b;" readonly placeholder="-">
                </div>

                <button type="button" id="btn_tambah" class="btn btn-primary w-100 py-3 fw-bold" style="border-radius: 12px; font-size: 1.1rem;">
                    <i class="fas fa-cart-plus me-2"></i> Tambah ke Keranjang
                </button>
            </div>
        </div>

        <div class="col-xl-8 col-lg-7">
            <div class="glass-card h-100 d-flex flex-column">
                <h4 class="mb-4 border-bottom pb-2"><i class="fas fa-shopping-cart"></i> Keranjang Belanja</h4>
                <div class="table-responsive flex-grow-1">
                    <table class="table table-modern table-hover" id="tabel_keranjang">
                        <thead>
                            <tr>
                                <th>Nama Obat</th>
                                <th class="text-center">Jumlah</th>
                                <th>Subtotal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr id="baris_kosong">
                                <td colspan="4" class="text-center py-5 text-muted">Belum ada item yang di-scan.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="total-box shadow">
                    <div>
                        <p class="mb-0 small opacity-75">Total Yang Harus Dibayar:</p>
                        <div id="total_bayar" class="big-price">Rp 0</div>
                    </div>
                    <button type="button" id="btn_simpan" class="btn-selesaikan">
                        SIMPAN &amp; CETAK <i class="fas fa-print ms-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // AKTIFKAN FITUR KETIK (SELECT2)
        $('#pilih_padawan, #pilih_obat').select2({
            placeholder: "-- Ketik Nama Obat --",
            allowClear: true,
            width: '100%'
        });

        $('#input_barcode').focus();

        // 1. SCAN BARCODE
        $('#input_barcode').on('keypress', function(e) {
            if (e.which == 13) {
                e.preventDefault();
                var barcode = $(this).val().trim();
                if (barcode !== "") {
                    $.ajax({
                        url: "/cek-barcode/" + barcode,
                        type: "GET",
                        success: function(response) {
                            if (response.success) {
                                $('#pilih_obat').val(response.data.id).trigger('change');
                                setTimeout(function() {
                                    $('#btn_tambah').click();
                                    $('#input_barcode').val('').focus();
                                }, 400);
                            } else {
                                alert("Obat tidak ditemukan!");
                                $('#input_barcode').val('').focus();
                            }
                        }
                    });
                }
            }
        });

        // 2. HITUNG HARGA DINAMIS & TEMBAK DATA AJAX K-MEANS
        function hitungHarga() {
            var opt = $('#pilih_obat option:selected');
            var kat = $('#kategori_pembeli').val();
            var idObat = $('#pilih_obat').val();

            var h = (kat === 'bidan') ? opt.data('harga-bidan') : (kat === 'reseller') ? opt.data('harga-retail') : opt.data('harga');
            if (h) {
                $('#harga_tampil').val('Rp ' + Math.round(h).toLocaleString('id-ID'));
            } else {
                $('#harga_tampil').val('');
            }

            // Jika form pilihan obat kosong, kembalikan ke tanda strip
            if (!idObat || idObat === "") {
                $('#input_fefo_expired').val('-');
                $('#input_fefo_sisa_hari').val('- Hari');
                $('#input_fefo_cluster').val('-').css('background-color', '#64748b').css('color', '#fff');
                return;
            }

            // AJAX mengambil data sisa hari & cluster K-Means secara real-time
            $.ajax({
                url: "{{ route('transaksi.batch-info') }}",
                type: "GET",
                data: { id_obat: idObat },
                success: function(res) {
                    if (res.success) {
                        $('#input_fefo_expired').val(res.expired_formatted);
                        $('#input_fefo_sisa_hari').val(res.sisa_hari + ' Hari');
                        $('#input_fefo_cluster').val(res.cluster_name);

                        // Ganti warna background klaster dinamis
                        if (res.cluster_id == 1) {
                            $('#input_fefo_cluster').css('background-color', '#dc3545').css('color', '#fff'); // Merah
                        } else if (res.cluster_id == 2) {
                            $('#input_fefo_cluster').css('background-color', '#ffc107').css('color', '#000'); // Kuning
                        } else {
                            $('#input_fefo_cluster').css('background-color', '#198754').css('color', '#fff'); // Hijau
                        }
                    } else {
                        $('#input_fefo_expired').val('-');
                        $('#input_fefo_sisa_hari').val('- Hari');
                        $('#input_fefo_cluster').val('-').css('background-color', '#64748b').css('color', '#fff');
                    }
                },
                error: function() {
                    $('#input_fefo_expired').val('-');
                    $('#input_fefo_sisa_hari').val('- Hari');
                    $('#input_fefo_cluster').val('-').css('background-color', '#64748b').css('color', '#fff');
                }
            });
        }
        
        // 🟢 PERBAIKAN KRUSIAL: Menambahkan event 'select2:select' agar Select2 mau memicu fungsi hitungHarga()
        $('#pilih_obat').on('change select2:select', hitungHarga);
        $('#kategori_pembeli').on('change', hitungHarga);

        // 3. TAMBAH KE TABEL KERANJANG
        $('#btn_tambah').on('click', function() {
            var id = $('#pilih_obat').val();
            var nama = $('#pilih_obat option:selected').text().trim();
            var hargaStr = $('#harga_tampil').val();
            var qty = parseInt($('#jumlah_beli').val());
            if (!id || !hargaStr || qty < 1) return;

            var harga = parseInt(hargaStr.replace(/[^0-9]/g, ''));
            var subtotal = harga * qty;
            $('#baris_kosong').remove();

            var row = `<tr>
                <td><strong>${nama}</strong></td>
                <td class="text-center">${qty}</td>
                <td class="subtotal_val" data-id="${id}" data-v="${subtotal}">Rp ${subtotal.toLocaleString('id-ID')}</td>
                <td class="text-center"><button class="btn btn-sm btn-outline-danger btn-del"><i class="fas fa-trash"></i></button></td>
            </tr>`;
            $('#tabel_keranjang tbody').append(row);
            updateTotal();
            $('#pilih_obat').val('').trigger('change');
            $('#jumlah_beli').val('1');
        });

        $(document).on('click', '.btn-del', function() {
            $(this).closest('tr').remove();
            if ($('#tabel_keranjang tbody tr').length === 0) {
                $('#tabel_keranjang tbody').append('<tr id="baris_kosong"><td colspan="4" class="text-center py-5 text-muted">Belum ada item yang di-scan.</td></tr>');
            }
            updateTotal();
        });

        function updateTotal() {
            var total = 0;
            $('.subtotal_val').each(function() { total += parseInt($(this).data('v')); });
            $('#total_bayar').text('Rp ' + total.toLocaleString('id-ID'));
        }

        // 4. SIMPAN & LANGSUNG CETAK DI TEMPAT
        $('#btn_simpan').on('click', function() {
            var items = [];
            
            $('#tabel_keranjang tbody tr').each(function() {
                if ($(this).attr('id') !== 'baris_kosong') {
                    var qty = parseInt($(this).find('td:eq(1)').text());
                    var subtotal = parseInt($(this).find('.subtotal_val').data('v'));
                    var obatId = $(this).find('.subtotal_val').data('id');
                    
                    if(obatId) {
                        items.push({
                            obat_id: obatId,
                            jumlah: qty,
                            harga_satuan: subtotal / qty,
                            subtotal: subtotal
                        });
                    }
                }
            });

            if (items.length === 0) {
                alert("Keranjang masih kosong!");
                return;
            }

            var tombol = $(this);
            tombol.prop('disabled', true).text('MENYIMPAN...');

            $.ajax({
                url: "{{ route('transaksi.store') }}",
                type: "POST",
                data: { 
                    _token: "{{ csrf_token() }}", 
                    total_harga: parseInt($('#total_bayar').text().replace(/[^0-9]/g, '')), 
                    items: items,
                    kategori_pembeli: $('#kategori_pembeli').val()
                },
                success: function(response) {
                    if(response.redirect_url) {
                        $.get(response.redirect_url, function(htmlStruk) {
                            $('#area-print-struk').html(htmlStruk);
                            window.print();
                            $('#area-print-struk').html('');
                            location.reload();
                        });
                    } else {
                        alert("Simpan Berhasil!");
                        location.reload();
                    }
                },
                error: function(xhr) {
                    tombol.prop('disabled', false).text('SIMPAN & CETAK');
                    alert("Terjadi kesalahan sistem.");
                    console.error(xhr.responseText);
                }
            });
        });
    });
</script>
@endsection