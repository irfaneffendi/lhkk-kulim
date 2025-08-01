<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;
    protected $table = 'kegiatan'; // 👈 Fix ini

    protected $fillable = [
        'bidang_id',
        'unit_kerja_id',
        'user_id',
        'tanggal',
        'uraian_kegiatan',
        'foto1',
        'foto2',
        'foto3',
        'foto4',
        'lampiran_pdf',
        'review_camat',
        'review_sekcam',
        'seen_review_camat',
        'seen_review_sekcam',
    ];



    public function user() {
        return $this->belongsTo(User::class);
    }

    public function unitKerja() {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    public function bidang()
    {
        return $this->belongsTo(Bidang::class, 'bidang_id');
    }

    public function isReviewed()
    {
        return $this->review_camat !== null && $this->review_sekcam !== null;
    }

    public function hasNewReviewForUser()
    {
        return ($this->review_camat !== null && !$this->seen_review_camat) ||
            ($this->review_sekcam !== null && !$this->seen_review_sekcam);
    }

}
