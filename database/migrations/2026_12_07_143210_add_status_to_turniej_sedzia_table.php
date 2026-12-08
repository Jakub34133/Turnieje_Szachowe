<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('turniej_sedzia', function (Blueprint $table) {
            $table->string('status')->default('zaakceptowane');
            $table->unique(['turniej_id', 'sedzia_id']);
        });
    }

    public function down(): void
    {
        Schema::table('turniej_sedzia', function (Blueprint $table) {
            $table->dropUnique(['turniej_id', 'sedzia_id']);
            $table->dropColumn('status');
        });
    }
};
