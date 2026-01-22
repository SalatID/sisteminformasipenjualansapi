<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Uuid;
use Illuminate\Database\Eloquent\SoftDeletes;

class KategoriUsia extends Model
{
    use HasFactory, Uuid, SoftDeletes;
    protected $table = 'kategori_usia';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'label',
        'usia_min',
        'usia_max',
        'tingkat_pendidikan',
        'created_by',
        'updated_by',
    ];
}
