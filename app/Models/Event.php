<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Uuid;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, Uuid, SoftDeletes;
    protected $table = 'event';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'nama',
        'eo',
        'tanggal_mulai',
        'tanggal_selesai',
        'tanggal_mulai_registrasi',
        'tanggal_selesai_registrasi',
        'lokasi',
        'deskripsi',
        'proposal',
        'banner',
        'profil_kurasi',
        'created_by',
        'updated_by',
    ];
}
