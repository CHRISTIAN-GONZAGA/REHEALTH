<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('route_destination', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained()->onDelete('cascade');
            $table->foreignId('destination_id')->constrained()->onDelete('cascade');
            $table->integer('stop_order')->nullable(); // Order of stop on route
            $table->timestamps();
            
            $table->unique(['route_id', 'destination_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('route_destination');
    }
};

