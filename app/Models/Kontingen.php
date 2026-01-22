<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Uuid;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kontingen extends Model
{
    use HasFactory, Uuid, SoftDeletes;
    protected $table = 'kontingen';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'nama',
        'pic',
        'nomor_telepon',
        'created_by',
        'updated_by',
    ];
}
