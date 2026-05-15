<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Armycorp extends Model
{
    use HasFactory;
      protected $fillable = [
    'denominacion'
      ];

      public function soldiers()
{
    return $this->hasMany(Soldier::class);
}

}
