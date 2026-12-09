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
        Schema::table('turniej_zawodnik', function (Blueprint $table) {
            $table->decimal('punkty_pomocnicze', 8, 1)->default(0);
        });

        Schema::table('turniej_zawodnik_historia', function (Blueprint $table) {
            $table->decimal('punkty_pomocnicze_historia', 8, 1)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('turniej_zawodnik', function (Blueprint $table) {
            $table->dropColumn('punkty_pomocnicze');
        });
        Schema::table('turniej_zawodnik_historia', function (Blueprint $table) {
            $table->dropColumn('punkty_pomocnicze_historia');
        });
    }
};
