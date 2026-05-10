<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tricycle_zones', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('coverage_description')->nullable();
            $table->decimal('fare_min', 8, 2)->nullable();
            $table->decimal('fare_max', 8, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('destination_tricycle_zone', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tricycle_zone_id')->constrained('tricycle_zones')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['destination_id', 'tricycle_zone_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('destination_tricycle_zone');
        Schema::dropIfExists('tricycle_zones');
    }
};

