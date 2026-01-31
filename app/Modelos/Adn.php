<?php

namespace App\Modelos;

use Illuminate\Database\Eloquent\Model;

class Adn extends Model
{

    // These are the columns Laravel is allowed to fill automatically
    protected $fillable = ['sequence', 'hasMutation'];
}
