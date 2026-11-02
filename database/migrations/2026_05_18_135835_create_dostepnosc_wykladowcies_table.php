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
        Schema::create('dostepnosc_wykladowcow', function (Blueprint $table) {
    $table->id();

    $table->foreignId('wykladowca_id')
          ->constrained('wykladowcy')
          ->onDelete('cascade');

    $table->string('dzien');

    $table->time('od');
    $table->time('do');

    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dostepnosc_wykladowcow');
    }
};
