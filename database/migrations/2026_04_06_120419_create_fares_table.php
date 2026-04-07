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
    Schema::create('fares', function (Blueprint $table) {
        $table->id();
        $table->foreignId('route_id')->constrained()->onDelete('cascade');
        $table->decimal('base_fare', 8, 2);
        $table->decimal('peak_surcharge', 8, 2)->default(0);
        $table->decimal('weekend_rate', 8, 2)->default(0);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fares');
    }
};
