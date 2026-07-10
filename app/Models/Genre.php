<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public $timestamps = false;

    public function spots()
    {
        return $this->hasMany(Spot::class);
    }

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }
}