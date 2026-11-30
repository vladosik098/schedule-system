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
        if (!Schema::hasTable('semestry')) {
            Schema::create('semestry', function (Blueprint $table) {
                $table->id();
                $table->string('nazwa');
                $table->string('rok_akademicki')->nullable();
                $table->date('data_rozpoczecia')->nullable();
                $table->date('data_zakonczenia')->nullable();
                $table->boolean('czy_aktywny')->default(false);
                $table->boolean('czy_zarchiwizowany')->default(false);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('semestry');
    }
};
