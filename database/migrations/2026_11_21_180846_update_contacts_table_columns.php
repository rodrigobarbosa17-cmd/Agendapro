<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            // Adiciona a coluna name se ela não existir
            if (!Schema::hasColumn('contacts', 'name')) {
                $table->string('name')->after('user_id');
            }
            if (!Schema::hasColumn('contacts', 'phone')) {
                $table->string('phone')->after('name');
            }
            if (!Schema::hasColumn('contacts', 'type')) {
                $table->string('type')->default('Pessoal')->after('phone');
            }
            if (!Schema::hasColumn('contacts', 'notes')) {
                $table->text('notes')->nullable()->after('type');
            }
        });
    }

    public function down(): void
    {
        // Opcional
    }
};