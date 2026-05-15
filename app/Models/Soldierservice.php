<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Soldier;
use App\Models\Service;


class Soldierservice extends Model
{
    use HasFactory;

    protected $fillable = [
    'id',

    'soldier_id',
    'service_id'
    
];

    public function soldiers()
{
    return $this->hasMany(Soldier::class);
}

public function services()
{
    return $this->hasMany(Service::class);
}
}
