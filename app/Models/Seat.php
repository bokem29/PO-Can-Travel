<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    protected $guarded = ['id'];

    public function bus() { return $this->belongsTo(Bus::class); }
    public function orderDetail() { return $this->hasOne(OrderDetail::class); }
}