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
    Schema::table('przedmioty', function (Blueprint $table) {

        $table->string('dzien');

        $table->time('od');

        $table->time('do');

    });
}

    /**
     * Reverse the migrations.
     */
public function down(): void
{
    Schema::table('przedmioty', function (Blueprint $table) {

        $table->dropColumn([
            'dzien',
            'od',
            'do'
        ]);

    });
}
};
