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
        if (Schema::hasTable('przedmioty') && !Schema::hasColumn('przedmioty', 'semestr_id')) {
            Schema::table('przedmioty', function (Blueprint $table) {
                $table->foreignId('semestr_id')
                    ->nullable()
                    ->after('grupa_id')
                    ->constrained('semestry')
                    ->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('przedmioty') && Schema::hasColumn('przedmioty', 'semestr_id')) {
            Schema::table('przedmioty', function (Blueprint $table) {
                $table->dropForeign(['semestr_id']);
                $table->dropColumn('semestr_id');
            });
        }
    }
};
