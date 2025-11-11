<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = ['id'];

    const STATUSES = ['pending', 'paid', 'cancelled'];

    public function user() { return $this->belongsTo(User::class); }
    public function schedule() { return $this->belongsTo(Schedule::class); }
    public function details() { return $this->hasMany(OrderDetail::class); }
}