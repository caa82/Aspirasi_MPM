<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Departemen extends Model
{
    use HasFactory;

    protected $table = 'departemen';
    protected $primaryKey = 'id_departemen';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_departemen',
        'nama_departemen',
        'status',
    ];

    public function aspirasi()
    {
        return $this->hasMany(Aspirasi::class, 'id_departemen', 'id_departemen');
    }
}
