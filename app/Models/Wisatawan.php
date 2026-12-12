<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wisatawan extends Model
{
    protected $table = 'wisatawans';

    protected $primaryKey = 'id_wisatawan';

    protected $fillable = [
    'nama',
    'no_telp',
    'telegram_chat_id',
];
}
