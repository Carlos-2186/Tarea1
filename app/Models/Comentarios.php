<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comentarios extends Model
{
    protected $table = 'comentarios';
    protected $primarykey = 'id';
    protected $filble = ['titulo','texto','autor','id'];
}
