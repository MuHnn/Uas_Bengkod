<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class JadwalPeriksa extends Model
{
    protected $table = 'jadwal_periksa';
    protected $guarded = [];
    public function dokter() { return $this->belongsTo(User::class, 'id_dokter'); }
}
