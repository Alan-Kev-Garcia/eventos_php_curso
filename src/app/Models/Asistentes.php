<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistentes extends Model
{
  protected $table = 'asistentes';
  protected $fillable = [
    'nombres',
    'primer_apellido',
    'segundo_apellido',
    'origen',
  ];
}
