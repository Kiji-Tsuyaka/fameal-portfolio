<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpotMenuItem extends Model
{
    use HasFactory;

    protected $fillable = ['spot_id', 'name'];

    public $timestamps = false;

    public function spot()
    {
        return $this->belongsTo(Spot::class);
    }
}