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
        Schema::create('agent', function (Blueprint $table) {
            $table->integer('agent_id', true);
            $table->string('naam')->nullable();
            $table->string('login', 100)->nullable();
            $table->string('wachtwoord')->nullable();
            $table->tinyInteger('nawerk')->default('0');
            $table->integer('nawerktijd')->default('15');
            $table->tinyInteger('uitgebreid')->default('0');
            $table->tinyInteger('inbound_keuze_scherm')->default('1');
            $table->string('uitbelnummer', 100)->default('');
            $table->string('personeelscode', 100)->default('');
            $table->string('geslacht', 10)->default('');
            $table->string('straatnaam', 100)->default('');
            $table->string('hnr', 20)->default('');
            $table->string('hnr_toev', 20)->default('');
            $table->string('postcode', 20)->default('');
            $table->string('woonplaats', 100)->default('');
            $table->string('telefoon', 100)->default('');
            $table->string('mobiel_nr', 100)->default('');
            $table->string('email', 100)->default('');
            $table->string('gebdatum', 20)->default('');
            $table->string('gebplaats', 100)->default('');
            $table->string('idnummer', 20)->default('');
            $table->string('bsn', 20)->default('');
            $table->string('reknr', 20)->default('');
            $table->datetime('start_datum')->nullable();
            $table->datetime('einde_proeftijd')->nullable();
            $table->datetime('indienst_datum')->nullable();
            $table->datetime('uitdienst_datum')->nullable();
            $table->text('uitdienst_opmerking')->nullable();
            $table->tinyInteger('reiskosten')->default('0');
            $table->double('reiskosten_bedrag', 4, 2)->nullable();
            $table->double('contract_uren', 4, 2)->nullable();
            $table->double('voorkeurs_uren', 4, 2)->nullable();
            $table->integer('beschik_regeling')->default('-1');
            $table->integer('type')->default('-1');
            $table->tinyInteger('controlcenter_popup')->default('0');
            $table->integer('uitzendbureau_id')->default('-1');
            $table->double('uurloon', 4, 2)->nullable();
            $table->integer('api_pas_id')->default('-1');
            $table->datetime('aangemaakt_datum')->nullable();
            $table->integer('aangemaakt_door')->default('-1');
            $table->tinyInteger('verwijderd')->default('0');
            $table->integer('verwijderd_door')->default('-1');
            $table->datetime('verwijderd_datum')->nullable();
            $table->string('remember_token', 100)->nullable();
            $table->string('api_token', 60)->nullable();
            $table->integer('inbound_geluidswaarschuwing')->unsigned()->default('0');
            $table->tinyInteger('inlog_nieuw')->nullable();
            $table->tinyInteger('inlog_oud')->nullable();
            $table->integer('chat_functie')->default('1');
            $table->integer('inloggen2fa')->default('0');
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
