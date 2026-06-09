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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            // Relación con el cliente que agenda
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Relación con el técnico responsable (puede ser nulo hasta que se asigne)
            $table->foreignId('technician_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Detalles del mantenimiento
            $table->enum('type', ['preventivo', 'correctivo']);
            $table->enum('status', ['pendiente', 'confirmada', 'completada'])->default('pendiente');
            $table->string('equipment_type');
            $table->integer('equipment_count')->default(1);
            $table->dateTime('scheduled_date');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
