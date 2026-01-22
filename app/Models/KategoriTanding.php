<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Uuid;
use Illuminate\Database\Eloquent\SoftDeletes;

class KategoriTanding extends Model
{
    use HasFactory, Uuid, SoftDeletes;
    protected $table = 'kategori_tanding';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'label',
        'kategori_berat',
        'created_by',
        'updated_by',
    ];
}
