<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Alumni extends Model {
    protected $table = 'alumni';
    protected $guarded = [];
    public $timestamps = false;
    public function user() { return $this->belongsTo(User::class); }
    public function tracerRespon() { return $this->hasMany(TracerRespon::class, 'alumni_id'); }
}