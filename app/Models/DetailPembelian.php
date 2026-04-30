namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPembelian extends Model
{
    protected $guarded = [];

    // Balik ke Header: Detail ini milik pembelian mana?
    public function pembelian()
    {
        return $this->belongsTo(Pembelian::class);
    }

    // Relasi ke Obat: Detail ini mencatat obat apa?
    public function obat()
    {
        return $this->belongsTo(Obat::class);
    }
}