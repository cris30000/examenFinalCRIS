<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Quarter;
use App\Models\Company;
use App\Models\Service;



class Soldier extends Model

{
    use HasFactory;

    protected $fillable = [
    'nombre',
    'apellido',
    'grado',
    'armycorp_id',
    'quarter_id',
    'company_id'
];

public function armycorps()
{
    return $this->belongsTo(Armycorp::class);
}

public function quarts()
{
    return $this->belongsTo(Quarter::class);
}

public function companies()
{
    return $this->hasMany(Company::class);
}
}




