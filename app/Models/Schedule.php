<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $guarded = ['id'];

    public function bus() { return $this->belongsTo(Bus::class); }
    public function route() { return $this->belongsTo(Route::class); }
    public function orders() { return $this->hasMany(Order::class); }
}