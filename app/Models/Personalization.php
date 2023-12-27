<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personalization extends Model
{
    use HasFactory;

    protected $table = 'personalization';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $guarded = [];
}
