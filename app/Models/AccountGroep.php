<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountGroep extends Model
{
    use HasFactory;

    protected $table = 'account_groep';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $guarded = [];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        $this->connection = env('DB_ORGANIZE');
    }
}
