<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    protected $guarded = ['id'];

    const TYPES = ['ekonomi', 'eksekutif', 'vip'];

    public function company() { return $this->belongsTo(BusCompany::class); }
    public function seats() { return $this->hasMany(Seat::class); }
    public function schedules() { return $this->hasMany(Schedule::class); }
}