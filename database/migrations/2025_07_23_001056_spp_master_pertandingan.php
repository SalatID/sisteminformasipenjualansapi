<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kategori_usia', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('label');
            $table->integer('usia_min');
            $table->integer('usia_max');
            $table->string('tingkat_pendidikan')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('kontingen', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama');
            $table->string('pic');
            $table->string('nomor_telepon')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('kategori_tanding', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('label');
            $table->boolean('kategori_berat')->default(false);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('berat_tanding', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('label');
            $table->uuid('kategori_usia_id');
            $table->integer('berat_min')->nullable();
            $table->integer('berat_max')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('peserta', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nik')->unique()->maxLength(16);
            $table->string('nama');
            $table->string('jenis_kelamin');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('asal_sekolah')->nullable();
            $table->string('tingkat_pendidikan')->nullable();
            $table->uuid('kontingen_id');
            $table->uuid('kategori_usia_id');
            $table->uuid('kategori_tanding_id');
            $table->uuid('event_id')->nullable();
            $table->uuid('berat_tanding_id')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('kontingen_id')->references('id')->on('kontingen');
            $table->foreign('kategori_usia_id')->references('id')->on('kategori_usia');
            $table->foreign('kategori_tanding_id')->references('id')->on('kategori_tanding');
            $table->foreign('berat_tanding_id')->references('id')->on('berat_tanding');
        });

        Schema::create('event', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama');
            $table->string('eo');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->date('tanggal_mulai_registrasi');
            $table->date('tanggal_selesai_registrasi');
            $table->string('lokasi')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('proposal')->nullable();
            $table->string('banner')->nullable();
            $table->string('profil_kurasi')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('model_has_roles', function (Blueprint $table) {
            $table->uuid('model_id')->change();
        });
        Schema::table('model_has_permissions', function (Blueprint $table) {
            $table->uuid('model_id')->change();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta');
        Schema::dropIfExists('berat_tanding');
        Schema::dropIfExists('kategori_tanding');
        Schema::dropIfExists('kontingen');
        Schema::dropIfExists('kategori_usia');
        Schema::dropIfExists('event');
        
    }
};
