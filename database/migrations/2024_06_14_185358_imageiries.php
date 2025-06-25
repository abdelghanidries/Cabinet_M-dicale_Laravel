<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('imageiries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('iddoctor');
            $table->string('nomdoctor');
            $table->unsignedBigInteger('idpatient');
            $table->string('nompatient');
            $table->string('IRM');
            $table->string('Tomodensitométrie');
            $table->string('Échographie');
            $table->string('Médecine_nucléaire');
            $table->string('Radiologie_interventionnelle');


            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('imageiries');
    }
};
