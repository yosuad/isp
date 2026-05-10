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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Datos personales
            $table->string('name');                                    // Nombre completo del usuario
            $table->string('email')->unique();                         // Correo electrónico único
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();                    // Contraseña (encriptada)

            // Información de documento
            $table->string('document_type', 21)->nullable();            // Ej: CC, NIT, CE
            $table->string('document_number', 30)->nullable()->unique();
           $table->string('document_file')->nullable();                            // Ruta de la cédula

            // Contacto
            $table->string('phone', 14)->nullable();
            $table->string('mobile', 14)->nullable();

            // Rol personalizado / etiqueta del rol
            $table->string('role_label', 50)->nullable();               // Ej: "Cajera 2", "Técnico Zona Norte"

            // Tokens y tiempos
            $table->rememberToken();
            $table->timestamps();
        });

        // Tabla para recuperación de contraseñas
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Tabla para sesiones activas
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
