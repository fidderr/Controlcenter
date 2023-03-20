<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuRechten extends Model
{
    use HasFactory;
    protected $table = 'menu_rechten';
    public $timestamps = false;
    protected $guarded = [];
}
