<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;
      protected $fillable = [
    'actividad'
      ];

      public function soldiers()
{
    return $this->hasMany(Soldier::class);
}

}