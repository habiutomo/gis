<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    protected $table = 'wilayah';
    protected $fillable = ['nama', 'provinsi', 'kategori', 'nilai', 'satuan', 'status', 'latitude', 'longitude', 'deskripsi'];
    protected function casts(): array { return ['latitude' => 'float', 'longitude' => 'float', 'nilai' => 'integer']; }
}
