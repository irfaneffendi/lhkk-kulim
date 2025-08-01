<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bidang extends Model
{
    use HasFactory;

    protected $table = 'bidang';

    protected $fillable = ['nama', 'unit_kerja_id'];

    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class, 'bidang_id');
    }

    // app/Models/SubKegiatan.php

    public function unitKerja() {
        return $this->belongsTo(UnitKerja::class);
    }

}
