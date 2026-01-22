<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Uuid;
use Illuminate\Database\Eloquent\SoftDeletes;

class BeratTanding extends Model
{
    use HasFactory,Uuid, SoftDeletes;
    protected $table = 'berat_tanding';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'label',
        'kategori_usia_id',
        'berat_min',
        'berat_max',
        'created_by',
        'updated_by',
    ];
}
