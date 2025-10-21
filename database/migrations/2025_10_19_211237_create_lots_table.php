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
        Schema::create('lots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->string('number');
            $table->string('block');
            $table->enum('status', ['available', 'reserved', 'sold'])->default('available');
            $table->decimal('total_value', 15, 2);
            $table->decimal('area', 10, 2);
            $table->decimal('manual_area', 10, 2)->nullable();
            $table->integer('installments_count')->default(1);
            $table->decimal('down_payment', 15, 2)->default(0);
            $table->decimal('adjustment_index', 5, 2)->default(0);
            $table->decimal('annual_interest_rate', 5, 2)->default(0);
            $table->text('polygon_coordinates')->nullable();
            $table->timestamps();

            $table->unique(['project_id', 'number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lots');
    }
};
