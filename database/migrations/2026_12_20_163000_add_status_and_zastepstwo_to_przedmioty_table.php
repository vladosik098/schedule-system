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
        if (Schema::hasTable('przedmioty')) {
            Schema::table('przedmioty', function (Blueprint $table) {
                if (!Schema::hasColumn('przedmioty', 'status')) {
                    $table->string('status')->default('Normalne')->after('semestr_id');
                }
                if (!Schema::hasColumn('przedmioty', 'zastepca_id')) {
                    $table->foreignId('zastepca_id')
                        ->nullable()
                        ->after('status')
                        ->constrained('wykladowcy')
                        ->nullOnDelete();
                }
                if (!Schema::hasColumn('przedmioty', 'uwagi')) {
                    $table->string('uwagi')->nullable()->after('zastepca_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('przedmioty')) {
            Schema::table('przedmioty', function (Blueprint $table) {
                if (Schema::hasColumn('przedmioty', 'zastepca_id')) {
                    $table->dropForeign(['zastepca_id']);
                    $table->dropColumn('zastepca_id');
                }
                if (Schema::hasColumn('przedmioty', 'status')) {
                    $table->dropColumn('status');
                }
                if (Schema::hasColumn('przedmioty', 'uwagi')) {
                    $table->dropColumn('uwagi');
                }
            });
        }
    }
};
