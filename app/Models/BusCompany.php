<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BusCompany extends Model
{
    protected $guarded = ['id'];

    public function buses() { return $this->hasMany(Bus::class); }
}