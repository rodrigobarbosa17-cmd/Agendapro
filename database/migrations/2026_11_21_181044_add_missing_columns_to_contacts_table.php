<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            // Adiciona as colunas caso elas ainda não existam na tabela
            if (!Schema::hasColumn('contacts', 'name')) {
                $table->string('name')->nullable();
            }
            if (!Schema::hasColumn('contacts', 'email')) {
                $table->string('email')->nullable();
            }
            if (!Schema::hasColumn('contacts', 'phone')) {
                $table->string('phone')->nullable();
            }
            if (!Schema::hasColumn('contacts', 'type')) {
                $table->string('type')->default('Pessoal');
            }
            if (!Schema::hasColumn('contacts', 'notes')) {
                $table->text('notes')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Caso precise reverter
    }
};