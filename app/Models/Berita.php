<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    protected $primaryKey = 'id_berita';

    protected $fillable = [
        'judul',
        'isi',
        'penulis',
    ];
}