<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->string('name')->nullable();
            $table->string('trip_rule')->nullable();
            $table->decimal('ticket_price', 10, 2)->nullable();
            $table->unsignedInteger('passenger_count')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'trip_rule',
                'ticket_price',
                'passenger_count',
            ]);
        });
    }
};