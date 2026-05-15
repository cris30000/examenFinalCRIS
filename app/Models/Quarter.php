<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Armycorp;


class Quarter extends Model
{
    use HasFactory;
      protected $fillable = [
    'nombre',
    'ubicacion'
      ];

      public function soldiers()
{
    return $this->hasMany(Soldier::class);
}

}