<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('poli', function (Blueprint $t) {
            $t->id(); $t->string('nama_poli');
            $t->timestamps();
        });
        Schema::create('users', function (Blueprint $t) {
            $t->id(); $t->string('nama'); $t->string('email')->unique(); $t->string('password'); $t->string('role')->default('pasien'); $t->string('alamat')->nullable(); $t->string('no_ktp')->nullable(); $t->string('no_hp')->nullable(); $t->string('no_rm')->nullable(); $t->foreignId('id_poli')->nullable()->constrained('poli')->nullOnDelete(); $t->rememberToken();
            $t->timestamps();
        });
        Schema::create('jadwal_periksa', function (Blueprint $t) {
            $t->id(); $t->foreignId('id_dokter')->constrained('users')->cascadeOnDelete(); $t->string('hari')->nullable(); $t->time('jam_mulai'); $t->time('jam_selesai');
            $t->timestamps();
        });
        Schema::create('daftar_poli', function (Blueprint $t) {
            $t->id(); $t->foreignId('id_pasien')->constrained('users')->cascadeOnDelete(); $t->foreignId('id_jadwal')->constrained('jadwal_periksa')->cascadeOnDelete(); $t->text('keluhan'); $t->unsignedInteger('no_antrian');
            $t->timestamps();
        });
        Schema::create('periksa', function (Blueprint $t) {
            $t->id(); $t->foreignId('id_daftar_poli')->constrained('daftar_poli')->cascadeOnDelete(); $t->date('tgl_periksa'); $t->text('catatan'); $t->unsignedInteger('biaya_periksa');
            $t->timestamps();
        });
        Schema::create('obat', function (Blueprint $t) {
            $t->id(); $t->string('nama_obat')->nullable(); $t->string('kemasan')->nullable(); $t->unsignedInteger('harga'); $t->unsignedInteger('stok')->default(0);
            $t->timestamps();
        });
        Schema::create('detail_periksa', function (Blueprint $t) {
            $t->id(); $t->foreignId('id_periksa')->constrained('periksa')->cascadeOnDelete(); $t->foreignId('id_obat')->constrained('obat')->cascadeOnDelete(); 
            $t->timestamps();
        });
        Schema::create('sessions', function (Blueprint $t) {
            $t->string('id')->primary();
            $t->foreignId('user_id')->nullable()->index();
            $t->string('ip_address', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->longText('payload');
            $t->integer('last_activity')->index();
        });
    }
    public function down(): void
    {
        foreach (['sessions','detail_periksa','obat','periksa','daftar_poli','jadwal_periksa','users','poli'] as $n) {
            Schema::dropIfExists($n);
        }
    }
};
