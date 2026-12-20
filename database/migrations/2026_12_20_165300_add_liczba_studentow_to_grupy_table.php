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
        if (Schema::hasTable('grupy') && !Schema::hasColumn('grupy', 'liczba_studentow')) {
            Schema::table('grupy', function (Blueprint $table) {
                $table->integer('liczba_studentow')->nullable()->after('kierunek_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('grupy') && Schema::hasColumn('grupy', 'liczba_studentow')) {
            Schema::table('grupy', function (Blueprint $table) {
                $table->dropColumn('liczba_studentow');
            });
        }
    }
};
