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
        if (!Schema::hasTable('zajecies')) {
            Schema::create('zajecies', function (Blueprint $table) {
                $table->id();

                $table->foreignId('wykladowca_id')
                    ->constrained()
                    ->onDelete('cascade');

                $table->string('przedmiot');
                $table->string('grupa');
                $table->string('sala');
                $table->string('dzien');
                $table->time('godzina_od');
                $table->time('godzina_do');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zajecies');
    }
};