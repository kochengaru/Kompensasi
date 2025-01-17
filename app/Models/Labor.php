<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Laporan;

class Labor extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'location', 'capacity', 'photo', 'description', 'facilities'];

    // Cast facilities ke array
    protected $casts = [
        'facilities' => 'array',
    ];
    public function jadwalBokings()
    {
        return $this->hasMany(JadwalBoking::class);
    }
    // App\Models\Labor.php
    public function laporans()
    {
        return $this->hasMany(Laporan::class);
    }


}
