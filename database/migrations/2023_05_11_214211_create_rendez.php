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
        Schema::create('rendezs', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->integer('rendez_num');
            $table->string('motif');
            $table->date('date');
            $table->time('heure');


             $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rendezs');
    }
};
