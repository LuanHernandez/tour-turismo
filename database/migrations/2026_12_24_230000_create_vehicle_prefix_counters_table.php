<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_prefix_counters', function (Blueprint $table) {
            $table->unsignedInteger('id')->primary();
            $table->unsignedBigInteger('last_number');
        });

        $last = 200;
        foreach (DB::table('vehicles')->pluck('prefix') as $prefix) {
            if (ctype_digit((string) $prefix)) {
                $last = max($last, (int) $prefix);
            }
        }
        DB::table('vehicle_prefix_counters')->insert(['id' => 1, 'last_number' => $last]);
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_prefix_counters');
    }
};
