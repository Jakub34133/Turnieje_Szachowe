<?php

use App\Enums\TytulTypEnum;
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
        Schema::create('tytuly', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('nazwa')->unique();
            $table->string('oznaczenie')->unique();
            $table->enum('typ', array_map(
                fn (TytulTypEnum $typ): string => $typ->value,
                TytulTypEnum::cases()
            ));
            $table->integer('norma_kobiet')->nullable();
            $table->integer('norma_mezczyzn')->nullable();
        });
    }

    /*TODO: przemyśleć pola: 
        Tytul(
            numer_zaswiadczenia (opcjonalnie),
            status (nadana, wysłana, odrzucona),
            id osoby, (lub string) która nadała
        )*/
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tytuly');
    }
};
