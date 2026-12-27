<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Periksa extends Model
{
    protected $table = 'periksa';
    protected $guarded = [];
    public function detail() { return $this->hasMany(DetailPeriksa::class, 'id_periksa'); }
}
