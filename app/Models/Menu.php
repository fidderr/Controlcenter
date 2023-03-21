<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\MenuRechten;

class Menu extends Model
{
    use HasFactory;
    protected $table = 'menu';
    protected $primaryKey = 'menu_id';
    public $timestamps = false;

    protected $guarded = [];


    public function MenuRechten() {
      return $this->hasMany(MenuRechten::class, 'menu_id', 'menu_id');
    }

    public function MenuRecht() {
      return $this->hasOne(MenuRechten::class, 'menu_id', 'menu_id');
    }
}
