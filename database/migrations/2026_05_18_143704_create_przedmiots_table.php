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
        Schema::create('przedmioty', function (Blueprint $table) {
    $table->id();

    $table->string('nazwa');

    $table->enum('typ', [
        'Wykład',
        'Laboratorium'
    ]);

    $table->foreignId('wykladowca_id')
          ->constrained('wykladowcy')
          ->onDelete('cascade');

    $table->foreignId('sala_id')
          ->constrained('sale')
          ->onDelete('cascade');

$table->foreignId('kierunek_id')
      ->constrained('kierunki')
      ->onDelete('cascade');

$table->foreignId('grupa_id')
      ->nullable()
      ->constrained('grupy')
      ->onDelete('cascade');

$table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('przedmioty');
    }
};
