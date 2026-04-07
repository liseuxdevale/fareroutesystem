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
    Schema::create('reports', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
        $table->enum('issue_type', [
            'Delay', 'Fare Issue', 'Vehicle Condition',
            'Route Change', 'Safety Concern', 'Staff Behavior', 'Other'
        ]);
        $table->text('description');
        $table->string('name')->nullable();   // optional for anonymous
        $table->enum('status', ['pending', 'approved', 'flagged', 'resolved'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
