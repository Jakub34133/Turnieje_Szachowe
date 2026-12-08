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
        if (! Schema::hasTable('tytul_zawodnik')) {
            Schema::create('tytul_zawodnik', function (Blueprint $table) {
                $table->id();
                $table->foreignId('zawodnik_id')->constrained('users')->onDelete('cascade');
                $table->foreignId('tytul_id')->constrained('tytuly')->onDelete('cascade');
                $table->date('data_nadania');
                $table->timestamps();
                $table->unique(['zawodnik_id', 'tytul_id']);
            });
        } else {
            try {
                Schema::table('tytul_zawodnik', function (Blueprint $table) {
                    $table->unique(['zawodnik_id', 'tytul_id']);
                });
            } catch (\Throwable) {
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tytul_zawodnik');
    }
};
