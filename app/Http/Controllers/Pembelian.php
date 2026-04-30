public function store(Request $request)
{
    // Gunakan Transaction supaya kalau detail gagal, header juga batal (Aman!)
    \DB::transaction(function () use ($request) {
        
        // 1. Simpan ke Tabel Pembelian (Header)
        $pembelian = \App\Models\Pembelian::create([
            'nomor_faktur' => $request->nomor_faktur,
            'distributor_id' => $request->distributor_id,
            'tgl_pembelian' => $request->tgl_pembelian,
            'total_bayar' => $request->total_bayar,
        ]);

        // 2. Simpan ke Tabel Detail Pembelian & Update Stok
        // (Asumsi input detail dikirim dalam bentuk array dari form)
        foreach ($request->details as $item) {
            $pembelian->details()->create([
                'obat_id' => $item['obat_id'],
                'jumlah' => $item['jumlah'],
                'harga_beli' => $item['harga_beli'],
                'tgl_kadaluarsa' => $item['tgl_kadaluarsa'],
            ]);

            // 3. UPDATE STOK DI TABEL OBAT
            $obat = \App\Models\Obat::find($item['obat_id']);
            $obat->increment('stok', $item['jumlah']);
        }
    });

    return redirect()->route('pembelian.index')->with('success', 'Data stok masuk berhasil disimpan!');
}