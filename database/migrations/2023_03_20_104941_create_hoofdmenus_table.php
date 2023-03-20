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
        Schema::create('hoofdmenu', function (Blueprint $table) {
            $table->increments('hoofdmenu_id');
            $table->string('hoofdmenu_naam',200);
            $table->string('hoofdmenu_route',200);
            $table->string('hoofdmenu_icon',200);
            $table->integer('hoofdmenu_volgnr')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hoofdmenu');
    }
};
