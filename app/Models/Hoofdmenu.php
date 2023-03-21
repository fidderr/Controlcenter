<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Menu;

class Hoofdmenu extends Model
{
    use HasFactory;
    protected $table = 'hoofdmenu';
    protected $primaryKey = 'hoofdmenu_id';
    public $timestamps = false;

    protected $guarded = [];

    public function Menus() {
        return $this->hasMany(Menu::class, 'hoofdmenu_id', 'hoofdmenu_id');
    }

}
