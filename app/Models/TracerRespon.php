<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TracerRespon extends Model {
    protected $table = 'tracer_respon';
    protected $guarded = [];
    public $timestamps = false;
    public function alumni() { return $this->belongsTo(Alumni::class, 'alumni_id'); }
    public function periode() { return $this->belongsTo(TracerPeriode::class, 'periode_id'); }
    public function jawaban() { return $this->hasMany(TracerJawaban::class, 'respon_id'); }
}