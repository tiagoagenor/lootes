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
        Schema::table('sales', function (Blueprint $table) {
            $table->integer('installments_count')->default(1)->after('sale_date');
            $table->foreignId('payment_type_id')->nullable()->constrained()->onDelete('set null')->after('installments_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['payment_type_id']);
            $table->dropColumn(['installments_count', 'payment_type_id']);
        });
    }
};
