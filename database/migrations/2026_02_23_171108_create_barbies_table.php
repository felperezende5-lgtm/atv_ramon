<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barbies', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Ex: Barbie Astronauta
            $table->string('profession')->nullable(); // Ex: Engenheira
            $table->integer('release_year')->nullable(); // Ex: 1965
            $table->string('collection')->nullable(); // Ex: Inspiring Women
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barbies');
    }
};