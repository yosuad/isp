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
        Schema::create('service_request_technicians', function (Blueprint $table) {
            $table->id();

            // Relación con la solicitud
            $table->foreignId('service_request_id')->constrained('service_requests')->onDelete('cascade');

            // Relación con el técnico (usuario)
            $table->foreignId('technician_id')->constrained('users')->onDelete('cascade');
        
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_request_technicians');
    }
};
