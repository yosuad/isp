<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_services', function (Blueprint $table) {
            $table->id();

            // User owner of the service
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            // Service type
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete();

            // Selected price
            $table->foreignId('service_price_id')->constrained('service_prices')->restrictOnDelete();

            // Service information
            $table->string('address')->nullable();
            $table->string('neighborhood', 100)->nullable();
            $table->string('stratum', 20)->nullable();
            $table->string('visit_schedule', 50)->nullable();
            $table->date('installation_date')->nullable();
            $table->string('service_status', 20)->default('preinscrito');

            // Tracking de estados
            $table->timestamp('pre_registered_at')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('retired_at')->nullable();

            // Discounts
            $table->decimal('discount', 10, 2)->default(0);
            $table->integer('discount_months')->nullable();

            // Document
            $table->string('service_file')->nullable();

            // Permiso portal
            $table->boolean('portal_enabled')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_services');
    }
};