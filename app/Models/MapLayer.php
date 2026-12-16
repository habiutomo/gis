<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MapLayer extends Model
{
    protected $table = 'map_layers';
    protected $fillable = ['nama', 'warna', 'deskripsi', 'aktif'];
    protected function casts(): array { return ['aktif' => 'boolean']; }
}
