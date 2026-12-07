<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wisatawan extends Model
{
    protected $table = 'wisatawans';

    protected $primaryKey = 'id_wisatawan';

    protected $fillable = [
        'nama',
        'email',
        'no_telp',
        'alamat',
        'telegram_chat_id',
    ];
}
