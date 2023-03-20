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
        Schema::create('menu_rechten', function (Blueprint $table) {
            $table->increments('rechten_id');
            $table->integer('type_id')->default(0);
            $table->integer('menu_id')->default(0);
            $table->tinyInteger('bewerken')->default(0);
            $table->tinyInteger('alleen_lezen')->default(0);
            $table->tinyInteger('verborgen')->default(0);
            $table->datetime('bewerkt_op')->nullable();
            $table->integer('bewerkt_door')->default(-1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_rechten');
    }
};
