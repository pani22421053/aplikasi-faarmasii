<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Import Excel Obat</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f6f9; }
        .box { max-width: 500px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin: 0 auto; }
        h2 { margin-top: 0; color: #333; }
        button { background-color: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; margin-top: 15px; font-weight: bold; }
        button:hover { background-color: #218838; }
        .alert-success { background-color: #d4edda; color: #155724; padding: 12px; border-radius: 4px; margin-bottom: 20px; font-weight: bold; }
    </style>
</head>
<body>

<div class="box">
    <h2>Import Data Faktur Obat</h2>
    <p style="color: #666; font-size: 14px;">Gunakan fitur ini untuk mengunggah file Excel pembelian obat secara massal.</p>
    <hr style="border: 0; border-top: 1px solid #eee; margin: 15px 0;">

    @if (session('status'))
        <div class="alert-success">
            {{ session('status') }}
        </div>
    @endif

    <form action="{{ route('obat.proses-excel') }}" method="POST" enctype="multipart/form-data">
        @csrf <label style="font-weight: bold; display: block; margin-bottom: 8px;">Pilih File Excel (.xlsx):</label>
        <input type="file" name="file_excel" accept=".xlsx, .xls" required>
        
        <br>
        <button type="submit">Mulai Import Data</button>
    </form>
</div>

</body>
</html>