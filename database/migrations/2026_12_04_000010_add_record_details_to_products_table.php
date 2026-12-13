<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('artist', 150)->default('Artista desconocido')->after('name');
            $table->string('record_label', 150)->nullable()->after('artist');
            $table->unsignedSmallInteger('release_year')->nullable()->after('record_label');
            $table->string('format', 30)->default('LP')->after('release_year');
            $table->string('condition', 50)->default('Nuevo')->after('format');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['artist', 'record_label', 'release_year', 'format', 'condition']);
        });
    }
};
