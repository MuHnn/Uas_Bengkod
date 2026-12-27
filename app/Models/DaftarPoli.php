<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DaftarPoli extends Model
{
    protected $table = 'daftar_poli';
    protected $guarded = [];
    public function jadwal() { return $this->belongsTo(JadwalPeriksa::class, 'id_jadwal'); }
    public function periksa() { return $this->hasOne(Periksa::class, 'id_daftar_poli'); }
}
