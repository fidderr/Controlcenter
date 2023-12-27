<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::connection(env('DB_ORGANIZE'))->create('account_groep', function (Blueprint $table) {
            $table->increments('groep_id');
            $table->string('naam', 100)->default('');
            $table->tinyInteger('verwijderd')->default('0');
            $table->integer('verwijderd_door')->default('-1');
            $table->datetime('verwijderd_datum')->nullable();
            $table->integer('niveau')->default('-1');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection(env('DB_ORGANIZE'))->dropIfExists('account_groep');
    }
};
