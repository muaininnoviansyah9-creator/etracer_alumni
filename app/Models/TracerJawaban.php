<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TracerJawaban extends Model {
    protected $table = 'tracer_jawaban';
    protected $guarded = [];
    public $timestamps = false;
    public function respon() { return $this->belongsTo(TracerRespon::class, 'respon_id'); }
    public function pertanyaan() { return $this->belongsTo(TracerPertanyaan::class, 'pertanyaan_id'); }
}