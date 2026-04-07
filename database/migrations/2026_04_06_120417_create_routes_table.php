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
    Schema::create('routes', function (Blueprint $table) {
        $table->id();
        $table->string('route_id')->unique();   // e.g. 101, 205
        $table->string('start_location');
        $table->string('end_location');
        $table->integer('number_of_stops');
        $table->enum('type', ['Express Bus', 'Regular Bus', 'Metro', 'Light Rail']);
        $table->enum('status', ['active', 'inactive'])->default('active');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
