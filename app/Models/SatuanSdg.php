<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SatuanSdg extends Model
{
    protected $table = 'satuan_sdgs';

    protected $primaryKey = 'id_satuan';

    protected $fillable = [
        'nama_satuan',
    ];

    public function indikatorSdgs(): HasMany
    {
        return $this->hasMany(
            IndikatorSdg::class,
            'id_satuan',
            'id_satuan'
        );
    }
}