<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TracerPertanyaan extends Model {
    protected $table = 'tracer_pertanyaan';
    protected $guarded = [];
    public $timestamps = false;
    public function periode() { return $this->belongsTo(TracerPeriode::class, 'periode_id'); }
    public function jawaban() { return $this->hasMany(TracerJawaban::class, 'pertanyaan_id'); }
}