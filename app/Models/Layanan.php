<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $primaryKey = 'id_layanan';

    protected $fillable = [
        'nama_layanan',
        'harga',
        'id_pihak_penerima',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
    ];

    public function pihakPenerima(): BelongsTo
    {
        return $this->belongsTo(
            PihakPenerima::class,
            'id_pihak_penerima',
            'id_pihak_penerima'
        );
    }

    public function detailPaketWisata(): HasMany
    {
        return $this->hasMany(
            DetailPaketWisata::class,
            'id_layanan',
            'id_layanan'
        );
    }
}
