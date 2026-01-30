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
        Schema::create('scans', function (Blueprint $table) {
            $table->id();
            $table->string('scan_number'); // e.g. "Scan 1"
            $table->decimal('physical_activity', 5, 2);
            $table->decimal('nutrition', 5, 2);
            $table->decimal('environment', 5, 2);
            $table->decimal('psychological_wellbeing', 5, 2);
            $table->decimal('sleeping_regime', 5, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scans');
    }
};
