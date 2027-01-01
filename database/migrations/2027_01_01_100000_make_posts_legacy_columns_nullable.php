<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Les colonnes historiques `subject` et `description` étaient NOT NULL,
     * alors que le formulaire d'article ne les remplit plus : l'INSERT échouait (500).
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('subject')->nullable()->change();
            $table->text('description')->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('posts')->whereNull('subject')->update(['subject' => '']);
        DB::table('posts')->whereNull('description')->update(['description' => '']);

        Schema::table('posts', function (Blueprint $table) {
            $table->string('subject')->nullable(false)->change();
            $table->text('description')->nullable(false)->change();
        });
    }
};
