<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TracerPeriode extends Model {
    protected $table = 'tracer_periode';
    protected $guarded = [];
    public $timestamps = false;
    public function pertanyaan() { return $this->hasMany(TracerPertanyaan::class, 'periode_id'); }
    public function respon() { return $this->hasMany(TracerRespon::class, 'periode_id'); }
}