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
        Schema::create('menu', function (Blueprint $table) {
            $table->increments('menu_id');
            $table->enum('hoofdmenu',['Agent beheer','Callcenter beheer','Project beheer','Operatie beheer Outbound','Operatie beheer Inbound','Planning','Rapportage','Instellingen','webcc']);
            $table->string('menu_naam',100)->default('');
            $table->integer('volgnr')->unsigned()->default(0);
            $table->string('route',100)->default('');
            $table->integer('bc_only')->default(0);
            $table->integer('hoofdmenu_id');
            $table->string('menu_naam_web',200);
            $table->integer('webcc_only')->default(0);
            $table->integer('volgnr_oudecc')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu');
    }
};
