<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incomes extends Model
{
    protected $fillable = [
        'income_id',      
        'date',  
        'quantity'
    ];
}
