<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hematologies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('iddoctor');
            $table->string('nomdoctor');
            $table->unsignedBigInteger('idpatient');
            $table->string('nompatient');
            $table->string('globules_rouges');
            $table->string('teneur_hemoglobine');
            $table->string('hematocrite');
            $table->string('globules_blancs');
            $table->string('formule_leucocytaire');
            $table->string('plaquettes');
            // Ajoutez les clés étrangères pour les admins et les doctors

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hematologies');
    }
};
