<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hoofdmenu extends Model
{
    use HasFactory;
    protected $table = 'hoofdmenu';
    public $timestamps = false;
    protected $guarded = [];
}
