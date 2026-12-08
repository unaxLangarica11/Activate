<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sesión 7 · Reto mensajes. Migración NUEVA que añade una columna a una tabla
 * que ya existe (no se toca la migración antigua).
 * Creada con: php artisan make:migration add_read_at_to_contact_messages_table
 */
return new class extends Migration
{
    public function up(): void
    {
        // Schema::table (no create): modifica una tabla existente
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->timestamp('read_at')->nullable(); // null = no leído
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropColumn('read_at');
        });
    }
};
