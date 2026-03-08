<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuariosModel extends Model
{
    public $table = 'usuarios';
    public $fillable = ['nome', 'sobrenome'];

    public $timestamps = false;
}
