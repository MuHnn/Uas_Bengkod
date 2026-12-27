<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DetailPeriksa extends Model
{
    protected $table = 'detail_periksa';
    protected $guarded = [];
    public function obat() { return $this->belongsTo(Obat::class, 'id_obat'); }
}
