<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Uuid;
use Illuminate\Database\Eloquent\SoftDeletes;

class Peserta extends Model
{
    use HasFactory, Uuid, SoftDeletes;
    protected $table = 'peserta';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'nik',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'asal_sekolah',
        'tingkat_pendidikan',
        'kontingen_id',
        'kategori_usia_id',
        'kategori_tanding_id',
        'event_id',
        'berat_tanding_id',
        'created_by',
        'updated_by',
    ];
}
