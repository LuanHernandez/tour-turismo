<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('prefix')->unique();
            $table->string('plate')->unique();
            $table->string('model');
            $table->string('chassis')->nullable();
            $table->string('vehicle_type');
            $table->unsignedInteger('capacity');
            $table->string('company')->nullable();
            $table->unsignedSmallInteger('year');
            $table->json('amenities')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};