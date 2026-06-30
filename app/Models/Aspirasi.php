<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aspirasi extends Model
{
    use HasFactory;

    protected $table = 'aspirasi';
    protected $primaryKey = 'id_aspirasi';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_aspirasi',
        'id_kategori',
        'id_departemen',
        'judul',
        'deskripsi',
        'lampiran',
        'status',
        'alasan_penolakan',
        'dokumentasi_persetujuan',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function departemen()
    {
        return $this->belongsTo(Departemen::class, 'id_departemen', 'id_departemen');
    }

    public function tanggapan()
    {
        return $this->hasMany(Tanggapan::class, 'id_aspirasi', 'id_aspirasi');
    }
}
