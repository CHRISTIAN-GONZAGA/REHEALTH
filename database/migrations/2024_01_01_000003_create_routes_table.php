<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->string('route_number', 10)->unique(); // R1, R2, etc.
            $table->string('name');
            $table->enum('direction', ['Eastbound', 'Westbound', 'Both']);
            $table->text('description')->nullable();
            $table->json('stops')->nullable(); // Array of stops
            $table->json('landmarks')->nullable(); // Array of landmarks
            $table->string('origin_terminal')->nullable();
            $table->string('destination_terminal')->nullable();
            $table->decimal('base_fare', 8, 2)->default(0.00);
            $table->text('old_route_reference')->nullable(); // "Gikan sa karaang ruta nga Route 10"
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};

